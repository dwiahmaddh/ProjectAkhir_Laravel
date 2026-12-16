@extends('layouts.admin')

@section('title', 'Pesan Masuk')

@section('content')
<h1 class="h4 mb-4">Pesan Masuk</h1>
<div class="card">
   <div class="table-responsive">
      <table class="table mb-0">
         <thead><tr><th>Tanggal</th><th>Nama</th><th>Email</th><th>Pesan</th><th class="text-right">Aksi</th></tr></thead>
         <tbody>
            @forelse ($messages as $message)
               <tr>
                  <td class="text-nowrap">{{ $message->created_at->format('d/m/Y H:i') }}</td>
                  <td>{{ $message->name }}</td>
                  <td><a href="mailto:{{ $message->email }}">{{ $message->email }}</a></td>
                  <td>{!! nl2br(e($message->message)) !!}</td>
                  <td class="text-right">
                     <form action="{{ route('admin.messages.destroy', $message->id) }}" method="POST" onsubmit="return confirm('Hapus pesan ini?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-outline-danger">Hapus</button>
                     </form>
                  </td>
               </tr>
            @empty
               <tr><td colspan="5" class="text-center text-muted py-4">Belum ada pesan.</td></tr>
            @endforelse
         </tbody>
      </table>
   </div>
</div>
<div class="mt-3">{{ $messages->links() }}</div>
@endsection
