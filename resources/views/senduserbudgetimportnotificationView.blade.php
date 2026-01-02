<x-mail::message>
    # Your Budget is ready for review!

    Hey {{ $user->name }},

    The budget you imported is ready to review. Please click on the link below to view your Budget.

    <x-mail::button :url="'http://localhost:8000/dashboard'" color="success">
        Click Here to view your Budget
    </x-mail::button>

    Thanks,
    {{ config('app.name') }} Admin Team


</x-mail::message>