<x-app-layout>
    <div class="flex px-16 flex-col">
        @if($errors->any())
        <h4>{{$errors->first()}}</h4>
        @endif
        <fieldset class="fieldset dark:bg-base-300 w-full bg-base-100 border border-base-300 p-4 rounded-box flex-grow">
            <legend class="fieldset-legend text-xl">Your Current Order</legend>

        </fieldset>
    </div>
</x-app-layout>