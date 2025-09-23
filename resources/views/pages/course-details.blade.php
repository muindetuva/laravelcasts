<h2>{{ $course->title }}</h2>
<h3>{{ $course->tagline }}</h3>
<p>{{ $course->description }}</p>
<p>{{ $course->videos_count }} Videos</p>
<ul>
    @foreach($course->learnings as $learning)
        <li>{{ $learning }}</li>
    @endforeach
</ul>
<img src="{{ asset('images/' . $course->image_name)}}" alt="Image of the course {{ $course->title }}">

<a href="#" class="paddle_button" data-items='[{"priceId": "pri_01k5w0qfccqsc6yk5nsg8vq6s8", "quantity": 1}]'>Buy now</a>

<script src="https://cdn.paddle.com/paddle/v2/paddle.js"></script>
<script type="text/javascript">
    @env('local')
        Paddle.Environment.set("sandbox");
    @endenv
    Paddle.Initialize({token: "{{ config('services.paddle.token') }}"});
</script>
