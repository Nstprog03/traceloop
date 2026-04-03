<!DOCTYPE html>
<html>
<head>
    <title>Barcode List</title>
    <style>
        table {
            width: 100%;
        }
        .mb-4 {
            margin-bottom: 1.5rem;
        }
        td {
            padding-bottom: 1.5rem;
        }
    </style>
</head>
<body>
    <table>
        <tr>
            @foreach($barcodes as $barcode)
                <td class="col-md-4 mb-4" {!! $barcode['style'] !!}>
                    <img src="{{ $barcode['barcode'] }}" alt="Barcode">
                </td>
                @if ($loop->iteration % 3 == 0)
                    </tr><tr>
                @endif
            @endforeach
        </tr>
    </table>
</body>
</html>