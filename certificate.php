<?php
// Include the main mPDF library file.
require_once __DIR__ . '/assets/vendor/autoload.php';

// Create an instance of the mPDF class.
$mpdf = new \Mpdf\Mpdf();

// Define some HTML content.
$html = '
<h1>Hello, World!</h1>
<p>This is a simple PDF document generated using mPDF.</p>
';

// Write the HTML content to the PDF.
$mpdf->WriteHTML($html);

// Output the PDF to the browser for download.
$mpdf->Output('my_pdf.pdf', 'D');
?>
