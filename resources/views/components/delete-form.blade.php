
@props(['action'])

{{-- Delete form with confirmation --}}
<form action="{{ $action }}" method="POST" class="inline-form"
      onsubmit="return confirm('Are you sure you want to delete this record?')">

    @csrf
    @method('DELETE')

    {{-- Delete button --}}
    <button type="submit" class="btn-danger">
        Delete
    </button>

</form>
