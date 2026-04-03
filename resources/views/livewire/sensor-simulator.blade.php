<div wire:poll.5s>
       <div class="grid grid-cols-2 gap-4">
              @foreach ($sensors as $sensor)
                                   <div class="p-4 border rounded shadow-sm">
                                                 <div class="font-semibold">{{ $sensor['name'] }}</div>
                                                 <div class="text-xl">
                                                        {{ number_format($sensor['value'], 2) }}
                                                 </div>
                                                 @if($sensor['value'] < $sensor['threshold']['min'] || $sensor['value'] > $sensor['threshold']['max'])
                                                                                    <div class="text-red-500 font-bold">Deviation Alert!</div>
                                                                      @else
                                                                                    <div class="text-green-500">Normal</div>
                                                                      @endif
                                                 <div class="text-sm text-gray-500">
                                                        Threshold: {{ $sensor['threshold']['min'] }} - {{ $sensor['threshold']['max'] }}
                                                 </div>
                                   </div>
                            @endforeach
       </div>
</div>