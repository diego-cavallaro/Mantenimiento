<ul>
   @foreach($childs as $child)
	 <li>
         <input type="checkbox" name="{{ $maquinaParte->PART_ID }}">
	     {{ $child->DESCRIPTION }}
	    @if(count($child->Partes))
            @include('manageChild',['childs' => $child->Partes])
        @endif
	 </li>
   @endforeach
</ul>