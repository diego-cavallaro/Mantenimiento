<ul>
   @foreach($childs as $child)
	 <li>
         <input type="checkbox" id ="{{ $maquinaParte->PART_ID }}" name="{{ $maquinaParte->PART_ID }}"
               {{ in_array($child->PART_ID, $parteMaquinasOT) ? 'checked' : '' }}>
	      {{ $child->DESCRIPTION }}
	      @if(count($child->Partes))
            @include('manageChild',['childs' => $child->Partes])
         @endif
	 </li>
   @endforeach
</ul>