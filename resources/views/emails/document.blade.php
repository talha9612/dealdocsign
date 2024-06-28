<h1>Resep Email</h1>

<p>Dear {{ $resepName }},</p>

<p>You have received a new document: {{ $document->document_name }}</p>

<p>View the document: <a href="{{ asset('storage/files/' . $document->chosen_file_image) }}">Download</a></p>

<p>Best regards,</p>
