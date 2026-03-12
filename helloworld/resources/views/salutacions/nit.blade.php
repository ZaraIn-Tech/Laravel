<body style="background-color: #2c3e50; color: white;">
    <h1>🌙 {{ $text_salutacio }}</h1>
    <p>Benvingut al sistema. Són les {{ $hora_actual }}.</p>
    
    @if(!$es_mati)
        <p>Esperem que tinguis un bon descans!</p>
    @endif
</body>