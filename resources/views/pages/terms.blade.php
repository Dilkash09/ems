<!-- resources/views/pages/privacy.blade.php -->
@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Privacy Policy</h1>
    <p>Last updated: {{ date('Y-m-d') }}</p>
    
    <h2>What data we collect</h2>
    <p>We collect the following personal information:</p>
    <ul>
        <li>Name</li>
        <li>Email address</li>
        <li>Password (hashed)</li>
        <li>Event booking history</li>
    </ul>
    
    <h2>Why we collect it</h2>
    <p>We use your information for:</p>
    <ul>
        <li>User authentication</li>
        <li>Event participation and booking management</li>
        <li>Communication about events</li>
    </ul>
    
    <h2>How we protect your data</h2>
    <p>We implement security measures including:</p>
    <ul>
        <li>Password hashing</li>
        <li>Access control</li>
        <li>Secure data storage</li>
    </ul>
    
    <h2>Your rights</h2>
    <p>You have the right to:</p>
    <ul>
        <li>View your personal data</li>
        <li>Update your information</li>
        <li>Request deletion of your data</li>
    </ul>
</div>
@endsection