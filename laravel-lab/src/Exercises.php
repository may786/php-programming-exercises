<?php
declare(strict_types=1);
use Illuminate\Support\Collection;
use Illuminate\Validation\Factory;
use Illuminate\Translation\ArrayLoader;
use Illuminate\Translation\Translator;
function groupRevenue(array $rows): Collection{return collect($rows)->groupBy('region')->map(fn($group)=>$group->sum('cents'));}
function activeCustomers(array $rows): Collection{return collect($rows)->where('active',true)->sortBy('name')->values();}
function uniqueProducts(array $rows): Collection{return collect($rows)->unique('sku')->values();}
function page(Collection $rows,int $page,int $size):Collection {if($page<1||$size<1)throw new InvalidArgumentException('Invalid page');return $rows->forPage($page,$size)->values();}
function invoiceErrors(array $data):array{$factory=new Factory(new Translator(new ArrayLoader(),'en'));return $factory->make($data,['customer'=>'required|string|max:100','items'=>'required|array|min:1','items.*.quantity'=>'required|integer|min:1','items.*.cents'=>'required|integer|min:0'])->errors()->toArray();}
function inventoryAlerts(array $rows): Collection{return collect($rows)->filter(fn($p)=>$p['quantity']<=$p['reorder'])->map(fn($p)=>$p['sku'])->values();}

// Exercise 7: validate an order payload, including repeated SKU values.
function orderErrors(array $data): array {
    $factory = new Factory(new Translator(new ArrayLoader(), 'en'));
    return $factory->make($data, [
        'status' => 'required|in:draft,submitted',
        'items' => 'required|array|min:1|max:100',
        'items.*.sku' => 'required|string|max:40|distinct',
        'items.*.quantity' => 'required|integer|min:1|max:1000',
    ])->errors()->toArray();
}

// Exercise 8: summarize completed orders using a single collection pipeline.
function completedOrderTotals(array $orders): Collection {
    return collect($orders)
        ->where('status', 'completed')
        ->groupBy('customer')
        ->map(fn(Collection $group) => $group->sum('cents'))
        ->sortKeys();
}
