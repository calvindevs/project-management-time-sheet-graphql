<div class="p-4 shadow rounded mb-4 flex justify-between items-center">
    <h1 class="text-xl font-bold"> {{ $pageTitle ?? 'Dashboard' }} </h1>
    <span>Hello <strong> {{ Auth::user()->name }} </strong> </span>
</div>
