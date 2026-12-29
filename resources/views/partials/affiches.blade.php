{{--
    Affiches d'un emplacement (gérées dans Administration → Affiches).
    Rien ne s'affiche s'il n'y a pas d'affiche active. S'il y en a plusieurs, elles défilent au doigt.
    Variables : $emplacement, et $serre (true quand le partiel est déjà dans un bloc .wrap).
--}}
@php $affiches = \App\Models\Banner::pour($emplacement); @endphp
@if($affiches->isNotEmpty())
    <div class="{{ empty($serre) ? 'wrap' : '' }} affiches-zone">
        <div class="affiches {{ $affiches->count() > 1 ? 'affiches-plusieurs' : '' }}">
            @foreach($affiches as $affiche)
                @if($affiche->link)
                    <a class="affiche" href="{{ $affiche->link }}"><img src="{{ $affiche->imageUrl() }}" alt="{{ $affiche->title }}" loading="lazy"></a>
                @else
                    <div class="affiche"><img src="{{ $affiche->imageUrl() }}" alt="{{ $affiche->title }}" loading="lazy"></div>
                @endif
            @endforeach
        </div>
    </div>
@endif
