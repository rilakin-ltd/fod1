<script{!! $cspScriptAttr ?? '' !!}>
(function () {
    var form = document.getElementById('mpInboxComposeForm');
    if (!form) {
        return;
    }

    var input = document.getElementById('mpInboxComposeInput');
    var sendBtn = document.getElementById('mpInboxSendBtn');
    var attachToggle = document.getElementById('mpInboxAttachToggle');
    var attachMenu = document.getElementById('mpInboxAttachMenu');
    var pickDocument = document.getElementById('mpInboxPickDocument');
    var pickImage = document.getElementById('mpInboxPickImage');
    var pickCamera = document.getElementById('mpInboxPickCamera');
    var fileQueue = document.getElementById('mpInboxFileQueue');
    var cameraBtn = document.getElementById('mpInboxCameraBtn');
    var preview = document.getElementById('mpInboxComposePreview');
    var maxFiles = 5;
    var pendingFiles = [];
    var isSending = false;

    function syncSendState() {
        var hasText = input && input.value.trim() !== '';
        var hasFiles = pendingFiles.length > 0;
        if (sendBtn) {
            sendBtn.disabled = !(hasText || hasFiles);
        }
    }

    function closeAttachMenu() {
        if (!attachMenu || !attachToggle) {
            return;
        }
        attachMenu.hidden = true;
        attachToggle.setAttribute('aria-expanded', 'false');
    }

    function openAttachMenu() {
        if (!attachMenu || !attachToggle) {
            return;
        }
        attachMenu.hidden = false;
        attachToggle.setAttribute('aria-expanded', 'true');
    }

    function assignInputFiles() {
        if (!fileQueue) {
            return;
        }
        var transfer = new DataTransfer();
        pendingFiles.forEach(function (file) {
            transfer.items.add(file);
        });
        fileQueue.files = transfer.files;
    }

    function renderPreview() {
        if (!preview) {
            return;
        }
        preview.innerHTML = '';
        if (pendingFiles.length === 0) {
            preview.hidden = true;
            return;
        }
        preview.hidden = false;
        pendingFiles.forEach(function (file, index) {
            var chip = document.createElement('span');
            chip.className = 'mp-inbox-compose-chip';
            chip.setAttribute('data-index', String(index));
            chip.appendChild(document.createTextNode(file.name));
            var remove = document.createElement('button');
            remove.type = 'button';
            remove.className = 'mp-inbox-compose-chip-remove';
            remove.setAttribute('aria-label', 'Remove ' + file.name);
            remove.textContent = '×';
            remove.addEventListener('click', function () {
                var i = parseInt(chip.getAttribute('data-index') || '0', 10);
                pendingFiles.splice(i, 1);
                assignInputFiles();
                renderPreview();
                syncSendState();
            });
            chip.appendChild(remove);
            preview.appendChild(chip);
        });
    }

    function addFiles(fileList) {
        if (!fileList || !fileList.length) {
            return;
        }
        Array.prototype.forEach.call(fileList, function (file) {
            if (pendingFiles.length >= maxFiles) {
                return;
            }
            var duplicate = pendingFiles.some(function (existing) {
                return existing.name === file.name && existing.size === file.size && existing.lastModified === file.lastModified;
            });
            if (!duplicate) {
                pendingFiles.push(file);
            }
        });
        assignInputFiles();
        renderPreview();
        syncSendState();
    }

    if (attachToggle && attachMenu) {
        attachToggle.addEventListener('click', function (e) {
            e.stopPropagation();
            if (attachMenu.hidden) {
                openAttachMenu();
            } else {
                closeAttachMenu();
            }
        });
        document.addEventListener('click', function () {
            closeAttachMenu();
        });
        attachMenu.addEventListener('click', function (e) {
            e.stopPropagation();
        });
    }

    if (attachMenu) {
        attachMenu.querySelectorAll('[data-inbox-pick]').forEach(function (btn) {
            btn.addEventListener('click', function () {
                var mode = btn.getAttribute('data-inbox-pick');
                closeAttachMenu();
                if (mode === 'document' && pickDocument) {
                    pickDocument.click();
                } else if (mode === 'image' && pickImage) {
                    pickImage.click();
                }
            });
        });
    }

    [pickDocument, pickImage, pickCamera].forEach(function (picker) {
        if (!picker) {
            return;
        }
        picker.addEventListener('change', function () {
            addFiles(picker.files);
            picker.value = '';
        });
    });

    if (cameraBtn && pickCamera) {
        cameraBtn.addEventListener('click', function () {
            pickCamera.click();
        });
    }

    var lastTypingPulse = 0;
    function pulseTyping() {
        var rt = window.mpInboxRealtime;
        if (!rt || !rt.typingUrl) {
            return;
        }
        var now = Date.now();
        if (now - lastTypingPulse < 1500) {
            return;
        }
        lastTypingPulse = now;
        fetch(rt.typingUrl, {
            method: 'POST',
            headers: {
                'Accept': 'application/json',
                'X-Requested-With': 'XMLHttpRequest',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '',
            },
            credentials: 'same-origin',
        }).catch(function () {});
    }

    if (input) {
        input.addEventListener('input', function () {
            syncSendState();
            pulseTyping();
        });
        input.addEventListener('keydown', function (e) {
            if (e.key === 'Enter' && !e.shiftKey) {
                e.preventDefault();
                if (sendBtn && !sendBtn.disabled) {
                    form.requestSubmit();
                }
            }
        });
    }

    form.addEventListener('submit', function (e) {
        assignInputFiles();
        e.preventDefault();

        if (isSending) {
            return;
        }

        if (sendBtn && sendBtn.disabled) {
            return;
        }

        var hasText = input && input.value.trim() !== '';
        var hasFiles = pendingFiles.length > 0;
        if (!hasText && !hasFiles) {
            return;
        }

        isSending = true;
        if (sendBtn) {
            sendBtn.disabled = true;
        }

        var body = new FormData(form);
        fetch(form.action, {
            method: 'POST',
            body: body,
            headers: {
                'Accept': 'application/json',
                'X-Requested-With': 'XMLHttpRequest',
            },
            credentials: 'same-origin',
        })
            .then(function (res) {
                return res.json().then(function (data) {
                    return { ok: res.ok, data: data };
                });
            })
            .then(function (result) {
                if (!result.ok) {
                    throw result.data;
                }
                if (result.data && result.data.message && window.mpInboxAppendMessages) {
                    window.mpInboxAppendMessages([result.data.message]);
                    if (result.data.last_id && window.mpInboxSetLastMessageId) {
                        window.mpInboxSetLastMessageId(result.data.last_id);
                    }
                }
                if (typeof window.mpInboxPollSidebar === 'function') {
                    window.mpInboxPollSidebar();
                }
                if (result.data && result.data.unread_count !== undefined && typeof window.mpInboxSetUnreadCount === 'function') {
                    window.mpInboxSetUnreadCount(result.data.unread_count);
                } else if (typeof window.mpInboxPollNavUnread === 'function') {
                    window.mpInboxPollNavUnread();
                }
                if (input) {
                    input.value = '';
                }
                pendingFiles = [];
                assignInputFiles();
                renderPreview();
                syncSendState();
            })
            .catch(function () {
                if (sendBtn) {
                    sendBtn.disabled = false;
                }
                syncSendState();
            })
            .finally(function () {
                isSending = false;
                syncSendState();
            });
    });

    syncSendState();
})();
</script>