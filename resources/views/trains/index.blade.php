@extends('layouts.app')

@section('content')

<div x-data="{ filterOpen:false }" class="space-y-6">


    <div class="flex gap-2">

        <input id="search"
        type="text"
        placeholder="Search train..."
        class="flex-1 p-3 rounded-xl border dark:bg-gray-800">

        <button
        @click="filterOpen=true"
        class="bg-cyan-600 text-white px-4 rounded-xl hover:bg-cyan-700 transition">

        Filter

        </button>

    </div>



    <div class="grid gap-4">

        @foreach($trains as $train)

            @include('components.train-card',['train'=>$train])

        @endforeach

    </div>



    <div class="pt-6">

        {{ $trains->links() }}

    </div>



    @include('components.filter')

</div>



<script>

const searchInput = document.getElementById('search')

searchInput.addEventListener('keyup',()=>{

    let value = searchInput.value.toLowerCase()

    document.querySelectorAll('.trainCard').forEach(card=>{

        let title = card.querySelector('.title').textContent.toLowerCase()

        card.style.display = title.includes(value) ? '' : 'none'

    })

})



function applyFilter(){

    let status = document.getElementById('statusFilter').value

    document.querySelectorAll('.trainCard').forEach(card=>{

        let s = card.querySelector('.status').textContent.toLowerCase()

        card.style.display = (status=='' || s==status) ? '' : 'none'

    })

}

</script>

@endsection