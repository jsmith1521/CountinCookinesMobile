<x-mail::message>
    # Your Budget is ready for review!

    Hey {{ $user->name }},

    The budget you requested to export is ready to download. Please click on the link below to dowload the file.

    <x-mail::button :url="'http://localhost:8000/downloadExport/' . $fileName" color="success">
        Click Here to download your file
    </x-mail::button>

    Thanks,
    {{ config('app.name') }} Admin Team


</x-mail::message>