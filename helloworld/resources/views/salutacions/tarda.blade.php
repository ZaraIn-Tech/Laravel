<body style="background-color: #ffe4b5;">
    <h1>🌇 {{ $text_salutacio }}</h1>
    <p>Benvingut al sistema. Són les {{ $hora_actual }}.</p>
    
    @if(!$es_mati)
        <p>Et recomanem una mica de descans!</p>
    @endif
</body>