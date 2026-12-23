<x-mail::message>
Hi Team,<br /><br />
You have received a new message from the contact form on your website.<br /><br />
<strong>First Name:</strong> {{$data->firstName}}<br />
<strong>Last Name:</strong> {{$data->lastName}}<br />
<strong>Email:</strong> {{$data->email}}<br />
<strong>Subject:</strong> {{$data->subject}}<br />
<strong>Message:</strong><br />{{$data->message}}<br /><br />
Please respond to the inquiry as soon as possible.<br /><br />
Best regards<br /><br />
Countin Cookies Website Team
</x-mail::message>