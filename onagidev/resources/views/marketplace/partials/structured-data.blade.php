@php
    /** @var array<int, array<string, mixed>>|array<string, mixed>|null $structuredData */
    $graphs = [];
    if (! empty($structuredData)) {
        $graphs = isset($structuredData['@context'])
            ? [$structuredData]
            : $structuredData;
    }
@endphp
@foreach ($graphs as $graph)
    <script type="application/ld+json"{!! $cspScriptAttr ?? '' !!}>@json($graph, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES)</script>
@endforeach