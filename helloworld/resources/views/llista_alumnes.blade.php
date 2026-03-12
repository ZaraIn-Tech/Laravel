<h1>Llistat d'Alumnes de DAW</h1>

<table border="1" cellpadding="10">
	<thead>
    	<tr>
        	<th>Nom</th>
        	<th>Població</th>
        	<th>Nota</th>
        	<th>Estat</th>
    	</tr>
	</thead>
	<tbody>
    	@forelse($llista as $alumne)
        	<tr>
            	<td>{{ $alumne['nom'] }}</td>
            	<td>{{ $alumne['poblacio'] }}</td>
            	<td>{{ $alumne['nota'] }}</td>
            	<td>
                	{{-- Fem servir un IF per decidir què escrivim --}}
                	@if($alumne['nota'] >= 5)
                    	<span style="color: green;">APROVAT</span>
                    @elseif($alumne['nota'] == 10)
                        <span style="color: gold; font-weight: bold;">HIGH HONOURS</span>
                	@else
                    	<span style="color: red;">SUSPÈS</span>
                	@endif
            	</td>
        	</tr>
    	@empty
        	{{-- Això es mostrarà si l'array està buit --}}
        	<tr>
            	<td colspan="4">No hi ha alumnes matriculats.</td>
        	</tr>
    	@endforelse
	</tbody>
</table>

<p>Total d'alumnes: {{ count($llista) }}</p>
