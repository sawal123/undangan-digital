<?php

namespace App\Livewire\AdminDemo;

use App\Models\Admin\Harga;
use App\Models\Admin\Promo;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\Rule;
use Livewire\Component;

class HargaDemo extends Component
{
    public string $promoName = '';

    public string $promoType = 'persen';

    public string $promoDiscount = '';

    public string $promoExpiredAt = '';

    public string $promoMinTransaction = '';

    public string $promoUsageLimit = '';

    public bool $promoIsActive = true;

    public ?int $promo_id = null;

    public string $hargaDasar = '';

    public string $flashSale = '';

    public ?int $harga_id = null;

    public bool $isEditPromo = false;

    public bool $isEditHarga = false;

    public function render()
    {
        return view('livewire.admin-demo.harga-demo', [
            'harga' => Harga::all(),
            'promo' => Promo::latest('id')->get(),
        ])->layout('components.layouts.admin-new');
    }

    public function resetInput(): void
    {
        $this->promoName = '';
        $this->promoType = 'persen';
        $this->promoDiscount = '';
        $this->promoExpiredAt = '';
        $this->promoMinTransaction = '';
        $this->promoUsageLimit = '';
        $this->promoIsActive = true;
        $this->promo_id = null;
        $this->hargaDasar = '';
        $this->flashSale = '';
        $this->harga_id = null;
        $this->isEditPromo = false;
        $this->isEditHarga = false;
        $this->resetValidation();
    }

    public function createPromo(): void
    {
        $this->resetInput();
        $this->dispatch('open-modal', name: 'promo-modal');
    }

    public function editHarga(int $id): void
    {
        $h = Harga::findOrFail($id);
        $this->harga_id = $h->id;
        $this->hargaDasar = (string) $h->harga;
        $this->flashSale = (string) ($h->flashsale ?? '');
        $this->isEditHarga = true;
        $this->resetValidation();
        $this->dispatch('open-modal', name: 'harga-modal');
    }

    public function updateHarga(): void
    {
        if (!$this->harga_id) {
            return;
        }

        $this->validate([
            'hargaDasar' => 'required|numeric|min:0',
            'flashSale' => 'nullable|numeric|min:0',
        ], [
            'hargaDasar.required' => 'Harga dasar wajib diisi.',
            'hargaDasar.min' => 'Harga dasar minimal 0.',
        ]);

        $h = Harga::findOrFail($this->harga_id);
        $h->update([
            'harga' => (int) $this->hargaDasar,
            'flashsale' => !empty($this->flashSale) ? (int) $this->flashSale : 0,
        ]);

        session()->flash('message', 'Harga berhasil diperbarui.');
        $this->resetInput();
        $this->dispatch('close-modal', name: 'harga-modal');
    }

    public function editPromo(int $id): void
    {
        $p = Promo::findOrFail($id);
        $this->promo_id = $p->id;
        $this->promoName = $p->kode;
        $this->promoType = in_array($p->type, ['persen', 'percentage'], true) ? 'persen' : 'nominal';
        $this->promoDiscount = (string) $p->promo;
        $this->promoExpiredAt = $p->expired_at ? Carbon::parse($p->expired_at)->format('Y-m-d') : '';
        $this->promoMinTransaction = (string) ($p->minimum_transaction ?? '');
        $this->promoUsageLimit = (string) ($p->usage_limit ?? '');
        $this->promoIsActive = (bool) ($p->isActive ?? true);
        $this->isEditPromo = true;
        $this->resetValidation();
        $this->dispatch('open-modal', name: 'promo-modal');
    }

    private function promoRules(): array
    {
        $discountRules = $this->promoType === 'persen' ? 'required|numeric|min:0|max:100' : 'required|numeric|min:0';

        return [
            'promoName' => [
                'required',
                'string',
                'max:100',
                Rule::unique('promos', 'kode')
                    ->ignore($this->promo_id)
                    ->where(fn ($q) => $q->whereRaw('UPPER(kode) = ?', [strtoupper(trim($this->promoName))])),
            ],
            'promoType' => 'required|in:persen,nominal',
            'promoDiscount' => $discountRules,
            'promoExpiredAt' => 'nullable|date',
            'promoMinTransaction' => 'nullable|numeric|min:0',
            'promoUsageLimit' => 'nullable|integer|min:0',
            'promoIsActive' => 'boolean',
        ];
    }

    private function promoPayload(): array
    {
        $payload = [
            'kode' => strtoupper(trim($this->promoName)),
            'type' => $this->promoType,
            'promo' => (int) $this->promoDiscount,
            'isActive' => $this->promoIsActive,
        ];

        if (Schema::hasColumn('promos', 'expired_at')) {
            $payload['expired_at'] = trim($this->promoExpiredAt) !== ''
                ? Carbon::parse($this->promoExpiredAt)->endOfDay()
                : null;
        }

        if (Schema::hasColumn('promos', 'minimum_transaction')) {
            $payload['minimum_transaction'] = trim($this->promoMinTransaction) !== ''
                ? (int) $this->promoMinTransaction
                : null;
        }

        if (Schema::hasColumn('promos', 'usage_limit')) {
            $payload['usage_limit'] = trim($this->promoUsageLimit) !== ''
                ? (int) $this->promoUsageLimit
                : null;
        }

        return $payload;
    }

    public function storePromo(): void
    {
        $this->validate($this->promoRules(), [
            'promoName.required' => 'Kode promo wajib diisi.',
            'promoName.unique' => 'Kode promo sudah digunakan.',
            'promoDiscount.max' => 'Diskon persentase tidak boleh melebihi 100%.',
        ]);

        Promo::create($this->promoPayload());

        session()->flash('message', 'Kode promo berhasil dibuat.');
        $this->resetInput();
        $this->dispatch('close-modal', name: 'promo-modal');
    }

    public function updatePromo(): void
    {
        if (!$this->promo_id) {
            return;
        }

        $this->validate($this->promoRules(), [
            'promoName.required' => 'Kode promo wajib diisi.',
            'promoName.unique' => 'Kode promo sudah digunakan.',
            'promoDiscount.max' => 'Diskon persentase tidak boleh melebihi 100%.',
        ]);

        $p = Promo::findOrFail($this->promo_id);
        $p->update($this->promoPayload());

        session()->flash('message', 'Kode promo berhasil diperbarui.');
        $this->resetInput();
        $this->dispatch('close-modal', name: 'promo-modal');
    }

    public function deletePromo(int $id): void
    {
        Promo::findOrFail($id)->delete();
        session()->flash('message', 'Kode promo berhasil dihapus.');
    }
}
