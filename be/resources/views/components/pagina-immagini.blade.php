@props(['page'])

@foreach ($page->images as $image)
    <figure class="page-figure">
        <figcaption>{{ $image->caption }}</figcaption>
        <img src="{{ $image->url() }}" alt="{{ $image->caption }}" class="page-image" loading="{{ $loop->first ? 'eager' : 'lazy' }}" decoding="async">
    </figure>
@endforeach