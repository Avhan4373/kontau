@props(['book', 'badge' => true, 'extra' => null])

@php
    $isJournal = ($book->kind ?? '') === 'jurnal';
    $disc = 0;
    if (is_numeric($book->price) && is_numeric($book->old_price) && $book->old_price > $book->price) {
        $disc = round((1 - $book->price / $book->old_price) * 100);
    }
    $classes = 'cover ' . ($book->cover_variant ?: 'cover--paper') . ($extra ? ' ' . $extra : '');
@endphp

<div class="{{ $classes }}" aria-hidden="true">
  <span class="cover-kicker">Kontau Publishing</span>
  <span class="cover-title">{{ $book->title }}</span>
  <span class="cover-author">{{ $isJournal ? 'Vol. 1 No. 1' : $book->author }}</span>
  @if ($badge)
    @if ($isJournal)
      <span class="cover-badge">Segera hadir</span>
    @elseif ($disc)
      <span class="cover-badge cover-badge--sale">&minus;{{ $disc }}%</span>
    @endif
  @endif
</div>
