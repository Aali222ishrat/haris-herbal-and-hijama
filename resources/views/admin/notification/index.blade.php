@extends('admin.layout')

@section('title','Notifications')

@section('content')

<div class="ad-page-head">
    <div>
        <h2>Notifications</h2>
        <small>Manage all admin notifications.</small>
    </div>

    @if($notifications->count())
    <form action="{{ route('admin.notifications.deleteAll') }}" method="POST"
          onsubmit="return confirm('Delete all notifications?')">
        @csrf
        @method('DELETE')

        <button class="ad-btn danger">
            <i class="fa-solid fa-trash"></i>
            Delete All
        </button>
    </form>
    @endif
</div>

<div class="ad-card">

    <div class="table-responsive">

        <table class="table align-middle">

            <thead>
                <tr>
                    <th width="60">#</th>
                    <th>Notification</th>
                    <th width="130">Status</th>
                    <th width="180">Date</th>
                    <th width="170">Action</th>
                </tr>
            </thead>

            <tbody>

            @forelse($notifications as $notification)

                <tr>

                    <td>
                        <i class="{{ $notification->icon ?? 'fa-solid fa-bell' }} text-{{ $notification->color ?? 'primary' }}"></i>
                    </td>

                    <td>

                        <strong>{{ $notification->title }}</strong>

                        <br>

                        <small class="text-muted">

                            {{ $notification->message }}

                        </small>

                    </td>

                    <td>

                        @if($notification->is_read)

                            <span class="badge bg-success">
                                Read
                            </span>

                        @else

                            <span class="badge bg-danger">
                                Unread
                            </span>

                        @endif

                    </td>

                    <td>

                        {{ $notification->created_at->diffForHumans() }}

                    </td>

                    <td class="d-flex gap-2">

                        @if($notification->link)

                        <a href="{{ route('admin.notifications.read',$notification->id) }}"
                           class="btn btn-sm btn-primary">

                            <i class="fa-solid fa-eye"></i>

                        </a>

                        @endif

                        <form action="{{ route('admin.notifications.destroy',$notification->id) }}"
                              method="POST"
                              onsubmit="return confirm('Delete notification?')">

                            @csrf
                            @method('DELETE')

                            <button class="btn btn-sm btn-danger">

                                <i class="fa-solid fa-trash"></i>

                            </button>

                        </form>

                    </td>

                </tr>

            @empty

                <tr>

                    <td colspan="5" class="text-center py-4">

                        No Notifications Found

                    </td>

                </tr>

            @endforelse

            </tbody>

        </table>

    </div>

</div>

@endsection