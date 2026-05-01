{{-- Category Pills --}}
<div class="cats" x-data="{ cat: 0 }">
    <div class="cats-in">
        @foreach($categories as $i => $c)
            <button class="cat-pill" :class="{ 'on': cat === {{ $i }} }" @click="cat = {{ $i }}">{{ $c }}</button>
        @endforeach
    </div>
</div>
