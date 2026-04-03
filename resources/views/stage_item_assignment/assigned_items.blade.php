@dd($items)
@foreach ($items as $item)
    <tr class="item-row" data-item-id="{{ $item->item_id }}">
        <td>
            <input type="text" class="form-control" value="{{ $item->item_name }}" disabled>
            <input type="hidden" name="items[]" value="{{ $item->item_id }}">
        </td>
        <td>
            <input type="number" name="values[{{ $item->item_id }}]" value="{{ $item->value }}" class="form-control">
        </td>
        <td>
            <button type="button" class="btn btn-danger remove-item-btn">Remove</button>
        </td>
    </tr>
@endforeach