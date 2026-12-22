<section class="shop" id="shop">
    <div class="container">

        @include('partials.category-strip')

        <div class="collection-grid">
            @foreach (config('emely.collections', [
                ['key' => 'ethnic',  'title' => 'Ethnic & Batik', 'image' => 'Pakaian (4).jpeg',     'bg' => '#F4ECE1'],
                ['key' => 'dresses', 'title' => 'Daily Dresses',  'image' => 'Pakaian (2).jpeg',     'bg' => '#F4ECE1'],
                ['key' => 'floral',  'title' => 'Printed Looks',  'image' => 'Pakaian (5).jpeg',     'bg' => '#F4ECE1'],
                ['key' => 'bottoms', 'title' => 'Casual Bottoms', 'image' => 'Celana Panjang.jpeg',  'bg' => '#F4ECE1'],
            ]) as $collection)

            @endforeach
        </div>

    </div>
</section>