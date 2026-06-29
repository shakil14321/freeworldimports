<h3>
    FreeWorldImports Email Verification
</h3>
<br>
<p>
    @if ($data['msg'] == 1)
        <P>We thank you for contacting us. Please continue your exercise by entering this code:</P>
    @elseif($data['msg'] == 2)
        <P>Please Continue your registration by using this Code:</P>
    @elseif($data['msg'] == 'subscription')
        <P>Please Continue your subscription by using this Code:</P>
    @endif
    
    <br>
<h1>{{ $data['code'] }}</h1>
<br>
</p>
<br>
<p>Thank You</p>
<br>
<p>
    Bizdev@FreeWorldImports
</p>
<p>
    <b>From:</b> <a href="mailto:support@freeworldimports.com">support@freeworldimports.com</a>
</p>
<p>
    <b>Sent:</b> {{ date('l, F j, Y, g:i a', strtotime($data['time'])) }}
</p>
<p>
    <b>To: </b>{{ $data['email'] }}
</p>
<p>
    <b> Subject:</b> FreeWorldImports Email Verification
</p>
