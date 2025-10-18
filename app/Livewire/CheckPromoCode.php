<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\PromoCode;

class CheckPromoCode extends Component
{ 
    public $promoCode;
    public $discount = 0;
    public $discount_type;
    public $isValid = false;
    public $message;

    public function checkPromoCode()
    {
    $promo = $this->findPromoCode($this->promoCode);

    if ($promo) {
        $this->applyPromoCode($promo);
    } else {
        $this->invalidatePromoCode();
    }

    $this->dispatchPromoCodeUpdate();
    }
    
    private function findPromoCode($promoCode)
    {
        return PromoCode::whereRaw('LOWER(code) = ?', [strtolower($promoCode)])
            ->where('valid_until', '>=', now())
            ->where('is_used', false)
            ->first();
    }

    private function applyPromoCode($promo)
    {
        $this->isValid = true;
        $this->discount = $promo->discount ?? 0;
        $this->discount_type = $promo->discount_type;
    }

    private function invalidatePromoCode()
    {
        $this->isValid = false;
        $this->discount = 0;
        $this->discount_type = null;
    }

    public function dispatchPromoCodeUpdate()
    {
        $this->dispatch('promoCodeUpdated', [
            'promo_code' => $this->promoCode,
            'discount' => $this->discount,
            'discount_type' => $this->discount_type,
        ]);
    }



    public function render()
    {
        return view('livewire.check-promo-code');
    }
}
