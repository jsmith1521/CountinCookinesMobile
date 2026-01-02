<x-mail::message>
    Your Upcoming Bills Due This Week

    Hey {{ $billsDue[0]->userName }},

    The following {{ count($billsDue) }} bill(s) are due this week:

    <x-mail::panel>
        <x-mail::table>
            | Budget Name | Bill Name | Type of Bill | Due Date | Amount |
            | ------------- | ------------- | ----------- | ----------- | ------------ |
            @foreach ($billsDue as $bill)
                | {{ $bill->name }} | {{ $bill->nameofOutgoing }} | {{ $bill->typeofOutgoing }} | {{ $bill->dueDate }} |
                ${{ $bill->amountofOutgoing }} |
            @endforeach
        </x-mail::table>
    </x-mail::panel>

    <x-mail::button :url="'http://localhost:8000/'" color="success">
        Click Here to View Your Bills
    </x-mail::button>

    Thanks,
    {{ config('app.name') }} Admin Team
</x-mail::message>