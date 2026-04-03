<?php

namespace App\Http\Livewire;

use Livewire\Component;

class IcuDashboard extends Component
{
    public $t = 0;
    public $labels = [];
    public $biomarkers = [];
    public $therapies = [];
    public $events = [];
    public $normalize = false;

    // Baselines
    private $therapyBase = [
        'Insulin'     => 4,
        'KCl'         => 0,
        'Heparin'     => 800,
        'Protamine'   => 0,
        'CRRT'        => 150,
        'Tocilizumab' => 0,
        'ABX'         => 0,
        'Norepi'      => 0.05,
        'HTS'         => 0,
    ];

    private $therapy = [];
    private $biomBaseline = [
        'K' => 4, 'Na' => 138, 'Glucose' => 110,
        'IL6' => 8, 'NGAL' => 100, 'antiXa' => 0.4,
        'Pct' => 0.1, 'MAP' => 75
    ];

    protected $listeners = ['tick' => 'simulateNext'];

    public function mount()
    {
        $this->therapy = $this->therapyBase;
    }

   public function simulateNext()
    {
        $this->t += 0.5;
        $events = [];

        // --- Biomarkers ---
        $biom = [
            'K'       => 4   + 0.30 * sin(0.40 * $this->t) + $this->noise(),
            'Na'      => 138 + 2.00 * sin(0.30 * $this->t + 1.2) + $this->noise(10),
            'Glucose' => 110 + 14  * sin(0.50 * $this->t - 1) + $this->noise(50),
            'IL6'     => max(0, 8 + 6 * sin(0.25 * $this->t - 0.5)) + $this->noise(2),
            'NGAL'    => 100 + 40 * max(0, sin(0.20 * $this->t - 1)) + $this->noise(10),
            'antiXa'  => 0.4 + 0.08 * sin(0.70 * $this->t + 0.7) + $this->noise(0.01),
            'Pct'     => max(0, 0.1 + 0.40 * sin(0.22 * $this->t - 0.3)) + $this->noise(0.02),
            'MAP'     => 75  + 6 * sin(0.60 * $this->t + 0.4) + $this->noise(),
        ];

        // --- Track previous values ---
        $prevTherapy = $this->therapy;

        // --- Apply therapy rules ---
        // Insulin
        if ($biom['K'] < 3.5 && $this->therapy['Insulin'] > 0) {
            $this->therapy['Insulin'] = 0;
        }

        // KCl
        $this->therapy['KCl'] = ($biom['K'] < 3.3) ? 20 : 0;

        // Heparin
        if ($biom['antiXa'] > 0.7 && $this->therapy['Heparin'] > 0) {
            $this->therapy['Heparin'] = 0;
        }

        // Protamine
        $this->therapy['Protamine'] = ($biom['antiXa'] > 0.7) ? 50 : 0;

        // CRRT
        $this->therapy['CRRT'] = $this->therapy['CRRT'] ?? 150;
        if ($biom['NGAL'] > 130 && $this->therapy['CRRT'] < 300) {
            $this->therapy['CRRT'] += 50;
        }

        // Tocilizumab
        $this->therapy['Tocilizumab'] = ($biom['IL6'] > 20) ? 80 : 0;

        // ABX
        $this->therapy['ABX'] = ($biom['Pct'] > 0.25) ? 1 : 0;

        // Norepi
        $this->therapy['Norepi'] = $this->therapy['Norepi'] ?? 0.05;
        if ($biom['MAP'] < 65) {
            $this->therapy['Norepi'] += 0.02;
        } else {
            $this->therapy['Norepi'] = max(0.05, $this->therapy['Norepi'] - 0.02);
        }

        // HTS
        $this->therapy['HTS'] = ($biom['Na'] < 130) ? 100 : 0;

        // Risk
        $risk = 0.002 * (
            abs($biom['K'] - 4) +
            max(0, $biom['antiXa'] - 0.4) * 5 +
            max(0, $biom['NGAL'] - 100) / 20
        );
        $this->therapy['Risk'] = $risk * 1000;

        // --- Add events only when therapy value changes ---
        foreach ($this->therapy as $name => $val) {
            $prev = $prevTherapy[$name] ?? null;
            if ($prev !== null && $val != $prev) {
                $events[] = [
                    'label' => $name,
                    'color' => $this->getTherapyColor($name),
                ];
            }
        }

        // --- Normalize if toggled ---
        if ($this->normalize) {
            foreach ($biom as $k => &$v) {
                $base = $this->biomBaseline[$k] ?? 1;
                $v = $base ? 100 * $v / $base : 0;
            }
            foreach ($this->therapy as $k => &$v) {
                $base = $this->therapyBase[$k] ?? 1;
                $v = $base ? 100 * $v / $base : 0;
            }
        }

        // --- Dispatch event for JS chart ---
        $this->dispatchBrowserEvent('icu-update', [
            'point' => [
                't'       => $this->t,
                'biom'    => $biom,
                'therapy' => $this->therapy,
                'events'  => $events,
            ]
        ]);

        $this->skipRender();
    }


    private function noise($scale = 0.02)
    {
        return $scale * (mt_rand() / mt_getrandmax() - 0.5);
    }

    public function toggleNormalize()
    {
        $this->normalize = !$this->normalize;

        $this->dispatchBrowserEvent('icu-normalize', [
            'normalize' => $this->normalize,
        ]);

        $this->skipRender(); // prevent rehydrate
    }

    public function render()
    {
        return view('livewire.icu-dashboard');
    }

    private function getTherapyColor($name)
    {
        return [
            'Insulin'     => 'gold',
            'KCl'         => 'olive',
            'Heparin'     => 'grey',
            'Protamine'   => 'black',
            'CRRT'        => 'blue',
            'Tocilizumab' => 'purple',
            'ABX'         => 'brown',
            'Norepi'      => 'teal',
            'HTS'         => 'navy',
            'Risk'        => 'red',
        ][$name] ?? 'black';
    }

}
