@props(['title'])

<div class="card bg-base-200 w-96 shadow-xl border border-base-300 h-fit">
    <div class="card-body p-4">
        <h2 class="card-title">{{ $title }}</h2>
        <div class="divider py-0 my-0"></div>
        <div class="join join-vertical">
            {{ $slot }}
        </div>
    </div>
</div>