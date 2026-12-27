<?php
require __DIR__.'/../vendor/autoload.php';
function eq($a,$b){if($a!==$b)throw new RuntimeException(var_export([$a,$b],true));}
eq(groupRevenue([['region'=>'UAE','cents'=>8],['region'=>'UAE','cents'=>3]])->all(),['UAE'=>11]);
eq(activeCustomers([['name'=>'Z','active'=>true],['name'=>'A','active'=>true]])->pluck('name')->all(),['A','Z']);
eq(uniqueProducts([['sku'=>'A'],['sku'=>'A']])->count(),1);
eq(page(collect([1,2,3]),2,2)->all(),[3]);
eq(invoiceErrors(['customer'=>'N','items'=>[['quantity'=>1,'cents'=>0]]]),[]);
eq(array_key_exists('items.0.quantity',invoiceErrors(['customer'=>'N','items'=>[['quantity'=>0,'cents'=>3]]])),true);
eq(inventoryAlerts([['sku'=>'A','quantity'=>2,'reorder'=>3],['sku'=>'B','quantity'=>6,'reorder'=>3]])->all(),['A']);
eq(orderErrors(['status'=>'draft','items'=>[['sku'=>'A','quantity'=>1]]]), []);
$errors = orderErrors(['status'=>'invalid','items'=>[['sku'=>'A','quantity'=>1],['sku'=>'A','quantity'=>0]]]);
eq(array_key_exists('status', $errors), true);
eq(array_key_exists('items.1.sku', $errors), true);
eq(array_key_exists('items.1.quantity', $errors), true);
eq(completedOrderTotals([
    ['customer'=>'Z','status'=>'completed','cents'=>100],
    ['customer'=>'A','status'=>'completed','cents'=>25],
    ['customer'=>'A','status'=>'completed','cents'=>50],
    ['customer'=>'A','status'=>'draft','cents'=>999],
])->all(), ['A'=>75,'Z'=>100]);
echo "12 checks passed\n";
