<?php
// errors();
// // Include the main mPDF library file.

// $id = $_REQUEST['id'];
// $round = $_REQUEST['round'];
// $rank = $_REQUEST['rank'];
// $name = $_REQUEST['name'];

// require_once './assets/vendor/autoload.php';
// // Create an instance of the mPDF class.
// $mpdf = new \Mpdf\Mpdf(['mode' => 'utf-8','default_font' => 'Nunito', 'format' => 'A4-L']);
// $mpdf->SetDefaultBodyCSS('background-image-resize', 6);

// $htmlContent = '
// <!DOCTYPE html>
// <html lang="en">
// <head>
//     <meta charset="UTF-8">
//     <meta http-equiv="X-UA-Compatible" content="IE=edge">
//     <meta name="viewport" content="width=device-width, initial-scale=1.0">
//     <title>Vivekananda QUIZ 2025 Certificate</title>
//     <style>
//         body {
//             background-image: url("https://vivekananda.yuvajanasamiti.org/assets/img/certificate.jpg") !important;
//             background-size: cover; /* Adjust this based on your image size */
//         }
//     </style>
// </head>
// <body>
//     <section style="position: relative;">
//         <div style="text-align:center;">
//         <h1 style="padding-top:325px; color:#6B3E0A ;"> '.$name.' </h1>
//         </div>
//         <p style="font-size:18px; padding-top:-24px; padding-left:160px; color:#6B3E0A ;"> '.$rank.'   &nbsp;   &nbsp;   &nbsp;   &nbsp;   &nbsp;   &nbsp;   &nbsp;   &nbsp;   &nbsp;         '.$round.' </p>
        
//         <h4 style="padding-top:85px;padding-left:140px; color:#6B3E0A ;"> Kovvur </h4>
//         <h4 style="padding-top:-4px;padding-left:140px; color:#6B3E0A ;"> '.date('d/m/Y').' </h4>
//     </section>
// </body>
// </html>
// ';

// $mpdf->WriteHTML($htmlContent);

// // Output the PDF to the browser for display.
// $mpdf->Output($participantId.' '.$contest.' Certificate.pdf', 'I');
?>

<?php 
errors(1);

controller('Participant');
$participant = new Participant();


 $register = $participant->registerParticipant1('Sayali Dixit', 'kirtidixit2203@gmail.com', '8767431102','2010-01-25',5, "individual",'dattatraya','Vidyamandir sangola','sangola');

echo "<pre>";
print_r($register);

            // if (empty($register['error'])) {

            //     controller('SendEmail');
            //     $sendemail = new SendEmail();
            //     $sendemail->sendMail($register['email'],$register['name'],"Vivekananda Quiz 2025","You have successfully registered for Vivekananda Quiz 2025");

    

            //     echo "no error";
            // }


?>














