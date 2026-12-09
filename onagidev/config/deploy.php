<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Post-pull deploy (shared hosting without cPanel "Deploy HEAD")
    |--------------------------------------------------------------------------
    |
    | Set DEPLOY_RUN_SECRET in .env, then POST to marketplace /_deploy/run with
    | header X-Deploy-Token: <secret>. Does not require a clean Git working tree.
    |
    */

    'secret' => trim((string) env('DEPLOY_RUN_SECRET', '')),

];