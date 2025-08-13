<?php

namespace App\Services;

use App\Models\Address;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class AddressService
{
    public function __construct(
        private readonly Address $address
    ) {}

    public function index(): Collection
    {
        return $this->address
            ->whereUserId(Auth::id())
            ->latest()
            ->get();
    }

    public function store(array $data)
    {
        $data['user_id'] = Auth::id();

        // If this address is being set as default, update all other addresses to not be default
        if (isset($data['is_default']) && $data['is_default'] == 1) {
            Address::where('user_id', Auth::id())
                   ->update(['is_default' => 0]);
        }

        return Address::create($data);
    }

    public function show(string $id): Address|false|null
    {
        $address = $this->address->find($id);
        
        if (!$address) {
            return null;
        }
        
        return $address->user_id === Auth::id() 
            ? $address 
            : false;
    }

    public function update(array $data, string $id): Address|false|null
    {
        $address = Address::find($id);

        if (!$address) {
            return null;
        }

        if ($address->user_id !== Auth::id()) {
            return false;
        }

        unset($data['user_id']); 
        if (isset($data['is_default']) && $data['is_default'] == 1) {
            Address::where('user_id', Auth::id())
                   ->update(['is_default' => 0]);
        }
        $address->update($data);

        return $address;
    }

    public function destroy(string $id): bool|null
    {
        try {
            DB::beginTransaction();
            
            $address = $this->address->find($id);
            
            if (!$address) {
                return null;
            }
            
            if ($address->user_id !== Auth::id()) {
                return false;
            }
            
            $address->delete();
            
            DB::commit();
            return true;
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    private function unsetDefaultAddresses(): void
    {
        $this->address
            ->whereUserId(Auth::id())
            ->where('is_default', true)
            ->update(['is_default' => false]);
    }
}