@php($labels = ['ongoing' => 'Đang phát hành', 'completed' => 'Hoàn thành', 'paused' => 'Tạm ngừng', 'discontinued' => 'Ngừng phát hành'])
<span class="story-status">{{ $labels[$status] ?? $status }}</span>
