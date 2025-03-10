<x-app-layout>
    <div class="flex px-32 flex-col pb-4">
        @if($errors->any())
        <div class="card card-sm shadow-sm bg-error text-error-content p-4 mt-4">
            <h2 class="card-title">There was an issue.</h2>
            @foreach($errors->all() as $error)
            <p>{{$error}}</p>
            @endforeach
        </div>
        @endif
        <fieldset class="fieldset dark:bg-base-300 w-full bg-base-100 border border-base-300 p-4 rounded-box flex-grow">
            <legend class="fieldset-legend text-xl">Order #{{ $order->id }}</legend>
            <div class="text-xl">
                Order was placed on
                <span class="font-bold">{{ date("D, d M o", $order->updated_at->timestamp) }}</span> at
                <span class="font-bold">{{ date("H:i", $order->updated_at->timestamp) }}</span>
            </div>
            <div class="text-xl">
                Order is for
                <span class="font-bold">{{ $order->is_delivery ? 'Delivery' : 'Collection' }}</span>
            </div>
            <div class="flex flex-col gap-4">
                @foreach ($pizzas as $pizza)
                <div class="card card-side bg-base-100 shadow-lg h-min">
                    <figure class="max-w-64 max-h-48">
                        <img src="{{ $pizza->image_url }}" alt="Image of {{ $pizza->name }}" />
                    </figure>
                    <div class="card-body">
                        <h2 class="card-title">{{ ucfirst($pizza->size) }} {{ $pizza->name }}</h2>
                        <p>{{ $pizza->description }}</p>
                        <div class="card-actions justify-between items-center">
                            <div class="flex flex-row gap-4 items-center justify-center align-middle">
                                <span class="font-bold text-lg">{{ $pizza->quantity }}</span>
                            </div>
                            <div class="flex flex-col items-end">
                                <span class="text-sm">£{{ number_format($pizza->single_price, 2) }} *
                                    {{ $pizza->quantity }}</span>
                                <span class="font-bold text-lg">£{{ number_format($pizza->total_price, 2) }}</span>
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach
                <div class="font-bold text-xl flex flex-row justify-between">
                    <span>Order Total: </span>
                    <span>£{{ number_format($order->total_price, 2) }}</span>
                </div>
                <form action="{{ route('order.reorder') }}" method="POST">
                    @csrf
                    <input type="hidden" name="order_id" value="{{ $order->id }}" />
                    <button class="btn btn-primary w-full">Reorder</button>
                </form>
        </fieldset>
    </div>
</x-app-layout>