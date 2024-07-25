<h1>Resep Email</h1>

<p>Dear {{ $resepName }},</p>

<p>You have received a new document: {{ $document->document_name }}</p>

<p>View the document: <a href="{{ route('document.update', $document->primary_id) }}">Document {{ $linkText }}</a></p>

<p>Best regards,</p>    