<div>
    @foreach ($contacts as $contact)
        <div>
            <p>Name: {{ $contact->name }}</p>
            <p>Email: {{ $contact->email }}</p>
            <p>Phone: {{ $contact->phone }}</p>
        </div>
    @endforeach
</div>
