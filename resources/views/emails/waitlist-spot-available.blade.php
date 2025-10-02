<!-- resources/views/emails/waitlist-spot-available.blade.php -->
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Waitlist Spot Available</title>
</head>
<body>
    <h2>Good News! A spot is available for {{ $event->title }}</h2>
    
    <p>Hello,</p>
    
    <p>A spot has become available for the event you were waitlisted for:</p>
    
    <ul>
        <li><strong>Event:</strong> {{ $event->title }}</li>
        <li><strong>Date & Time:</strong> {{ $event->date_time->format('F j, Y, g:i a') }}</li>
        <li><strong>Location:</strong> {{ $event->location }}</li>
    </ul>
    
    <p>Hurry and book your spot before it's gone!</p>
    
    <p>
        <a href="{{ route('events.show', $event) }}" style="background-color: #007bff; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px;">
            Book Now
        </a>
    </p>
    
    <p>Best regards,<br>Event Management System</p>
</body>
</html>