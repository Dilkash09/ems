<!-- resources/views/events/show.blade.php -->
@elseif($availableSpots <= 0 && $isUpcoming)
    <div class="alert alert-warning">
        This event is fully booked.
        
        @auth
            @if(auth()->user()->isAttendee())
                @if(!$event->isWaitlistedBy(auth()->user()))
                    <form action="{{ route('waitlist.join', $event) }}" method="POST" class="mt-2">
                        @csrf
                        <button type="submit" class="btn btn-outline-primary">
                            Join Waitlist
                        </button>
                    </form>
                @else
                    <div class="mt-2">
                        <p>You are on the waitlist for this event.</p>
                        <form action="{{ route('waitlist.leave', $event) }}" method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-outline-danger">
                                Leave Waitlist
                            </button>
                        </form>
                    </div>
                @endif
            @endif
        @else
            <div class="mt-2">
                Please <a href="{{ route('login') }}">login</a> as an attendee to join the waitlist.
            </div>
        @endauth
    </div>
@elseif(!$isUpcoming)
    <div class="alert alert-info">
        This event has already occurred.
    </div>
@endauth