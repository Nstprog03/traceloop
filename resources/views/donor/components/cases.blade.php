@for ($i = 0; $i < 4; $i++)
    <div class="d-flex" id="boxes">
        @for ($j = 0; $j < 3; $j++)
            @php
            $textboxIndex = $i * 3 + $j;
            $value = in_array($textboxIndex, $filledTextBoxes) ? 'SHB' . rand(10000, 99999) : '';
            @endphp
            <div class="pe-5 border-bottom-0 mb-3 mt-2">
                <input type="text" readonly id="{{$i.$j}}" class="alltextsucn form-control" name="cases_loose[{{$i.$j}}]" value="" style="width:110px;"/>
                {{--<span>{{ rand(0, 1) ? 'Qualified' : 'Applicant'}}</span>--}}
            </div>
        @endfor
    </div>
@endfor