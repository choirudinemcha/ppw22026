<h1>Halo dari controller newpost</h1>

@foreach ($posts as $post)
    <p>{{ $post->title }}</p>
    <p>{{ $post->description }}</p>
    <p>{{ $post->created_at }}</p>
    <hr>
@endforeach