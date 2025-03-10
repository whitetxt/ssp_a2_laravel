<x-app-layout>
    <div class="flex px-32 flex-col pb-4">
        @if($errors->any())
        <div class="card card-sm shadow-sm bg-error text-error-content p-4 mt-4">
            <h2 class="card-title">There was an issue submitting your order.</h2>
            @foreach($errors->all() as $error)
            <p>{{$error}}</p>
            @endforeach
        </div>
        @endif
        <fieldset
            class="fieldset dark:bg-base-300 w-full bg-base-100 border border-base-300 p-4 rounded-box flex-grow overflow-y-auto">
            <legend class="fieldset-legend text-xl">Previous Orders</legend>
            <div class="flex flex-row flex-wrap gap-4">
                @foreach ($orders as $order)
                <div class="card card-side bg-base-100 shadow-sm max-w-[calc(25%-1rem)]">
                    <figure class="max-w-[25%] grid! grid-cols-2">
                        @foreach (array_slice($order->pizzas->toArray(), 0, 4) as $pizza)
                        <img src="{{ $pizza['pizza']['image_url'] }}" alt="Image of {{ $pizza['pizza']['name'] }}"
                            class="last:odd:col-span-2" />
                        @endforeach
                    </figure>
                    <div class="card-body">
                        <h2 class="card-title">Order #{{ $order->id }}</h2>
                        <p>{{ date("D, d M o", $order->updated_at->timestamp) }} -
                            £{{ number_format($order->total_price, 2) }}</p>
                        <div class="card-actions justify-end">
                            <a class="btn btn-primary" href="{{ route('order.show', ['id' => $order->id]) }}">More
                                Info</a>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </fieldset>
    </div>
</x-app-layout>