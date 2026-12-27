<?php
declare(strict_types=1);
function groupTotals(array $rows): array {
 $result=[]; foreach($rows as $row){$k=$row['category'];$result[$k]=($result[$k]??0)+$row['cents'];} return $result;
}
function slug(string $s): string {return trim(preg_replace('/[^a-z0-9]+/', '-', strtolower($s)), '-');}
function paginate(array $items,int $page,int $size): array {if($page<1||$size<1)throw new InvalidArgumentException('Invalid page');return array_slice($items,($page-1)*$size,$size);}
function validEmail(string $email): bool {return filter_var($email,FILTER_VALIDATE_EMAIL)!==false;}
function invoiceTotal(array $lines,int $taxBasisPoints): int {
 if($taxBasisPoints<0||$taxBasisPoints>10000)throw new InvalidArgumentException('Invalid tax');
 $subtotal=0;foreach($lines as $line){if($line['qty']<1||$line['cents']<0)throw new InvalidArgumentException('Invalid line');$subtotal+=$line['qty']*$line['cents'];}return $subtotal+(int)round($subtotal*$taxBasisPoints/10000);
}
function countWords(string $text): array {$words=preg_split('/[^a-z0-9]+/',strtolower($text),-1,PREG_SPLIT_NO_EMPTY);return array_count_values($words);}
function uniqueSku(array $rows): array {$seen=[];$out=[];foreach($rows as $row){if(isset($seen[$row['sku']]))continue;$seen[$row['sku']]=true;$out[]=$row;}return $out;}
function csvRow(array $fields): string {$stream=fopen('php://temp','r+');fputcsv($stream,$fields,',','"','');rewind($stream);$out=stream_get_contents($stream);fclose($stream);return $out;}
