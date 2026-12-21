{{-- <!DOCTYPE html>
<html>
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">

    <title>Your Email Subject</title>
   <style>
p{
    text-align: center;
}

   </style>

</head>
<body > --}}
    @component('mail::message')
        {!! $htmlContent !!}
        {!! html_entity_decode($emailContent) !!}
    @endcomponent

    {{-- <div style="text-align: center;">
        {!! $htmlContent !!}<br>
        {!! $emailContent !!}
    
    </div> --}}

{{-- </body>
</html> --}}