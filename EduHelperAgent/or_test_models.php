<?php
$key='';
foreach (file(__DIR__.'/.env', FILE_IGNORE_NEW_LINES|FILE_SKIP_EMPTY_LINES) as $line) {
  if (str_starts_with(trim($line), '#') || !str_contains($line,'=')) continue;
  [$k,$v]=explode('=', $line, 2);
  if (trim($k)==='OPENROUTER_API_KEY') $key=trim($v,"\"'");
}
$models=['openrouter/free','openai/gpt-oss-20b:free','openai/gpt-4o-mini'];
foreach($models as $model){
  $payload=json_encode(['model'=>$model,'messages'=>[['role'=>'user','content'=>'Say hello']]]);
  $ch=curl_init('https://openrouter.ai/api/v1/chat/completions');
  curl_setopt_array($ch,[CURLOPT_RETURNTRANSFER=>true,CURLOPT_TIMEOUT=>45,CURLOPT_POST=>true,CURLOPT_POSTFIELDS=>$payload,CURLOPT_HTTPHEADER=>['Authorization: Bearer '.$key,'Content-Type: application/json','HTTP-Referer: http://localhost','X-Title: EduHelperAgent']]);
  $out=curl_exec($ch); $err=curl_error($ch); $code=curl_getinfo($ch,CURLINFO_HTTP_CODE); curl_close($ch);
  if($err){ echo $model.' => CURL_ERROR: '.$err.PHP_EOL; continue; }
  echo $model.' => HTTP '.$code.PHP_EOL;
  if($code>=400){ echo substr($out,0,260).PHP_EOL; }
}
