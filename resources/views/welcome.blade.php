<!DOCTYPE html>
<html>
<head>
    <title>All Contacts</title>
</head>
<body>
    <h1>All Contacts</h1>
    <ul>
        @foreach ($contacts as $contact)
            <li>{{ $contact->name }} - {{ $contact->email }}</li>
        @endforeach
    </ul>
</body>
</html>
```[cite: 57, 58]