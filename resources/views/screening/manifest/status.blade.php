<?php 
$status = [
    '' => 'Pending', 
    '1' => 'Open',
    '2' => 'Shipped'
]; 

$colors = [
    '' => 'bg-pink text-dark',   // Pink background, black text for Pending
    '1' => 'bg-success',         // Green for Open
    '2' => 'bg-primary'          // Blue for Shipped
];
?>

<style>
    .bg-pink {
        background-color: #ffc0cb !important; /* Pink color */
    }
</style>

<div class="d-flex justify-content-left">
    <span class="badge my-1 me-1 {{ $colors[$row->status] ?? 'bg-secondary' }}">
        {{ $status[$row->status] ?? '-' }}
    </span>
</div>
