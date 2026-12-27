<?php
declare(strict_types=1);
require __DIR__.'/../src/exercises.php';
function eq($actual,$expected): void {if($actual!==$expected)throw new RuntimeException(var_export([$actual,$expected],true));}
eq(groupTotals([['category'=>'A','cents'=>5],['category'=>'A','cents'=>8]]),['A'=>13]);
eq(slug(' Dubai, UAE! '),'dubai-uae');
eq(paginate([1,2,3],2,2),[3]);
eq(validEmail('user@example.com'),true);eq(validEmail('bad'),false);
eq(invoiceTotal([['qty'=>2,'cents'=>100]],500),210);
eq(countWords('red red BLUE'),['red'=>2,'blue'=>1]);
eq(uniqueSku([['sku'=>'A'],['sku'=>'A'],['sku'=>'B']]),[['sku'=>'A'],['sku'=>'B']]);
eq(csvRow(['a,b','c']),'"a,b",c'."
");
try{invoiceTotal([['qty'=>0,'cents'=>100]],500);throw new RuntimeException('Expected validation failure');}catch(InvalidArgumentException $e){}
echo "10 checks passed
";
