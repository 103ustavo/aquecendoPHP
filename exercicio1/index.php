<?php 
    $numbers = [12,7,25,3,18,9,10,21];
    $menorNumero = 0;
    $numerosPares = 0;
    $numerosImpares = 0;
    
    function tamanhoArray($array){
        $tamanho = 0;
        foreach($array as $i){
            $tamanho++;
        }
        return $tamanho;
    }

    function exibirListaNumeros($array){
        $lista="";
        for($i=0;$i<tamanhoArray($array);$i++){
            if ($i==tamanhoArray($array)-1){
                $lista = $lista . $array[$i];
            } else {
                $lista = $lista . $array[$i].", ";
            }
        }
        return $lista;
    }

    function pegarSoma($array){
        $soma = 0;
        foreach($array as $i){
            $soma = $soma + $i;
        }
        return $soma;
    }
    function pegarMedia($array){
        $media = 0;
        $tamanho = tamanhoArray($array);
        foreach($array as $i){
            $media = pegarSoma($array)/$tamanho;
        }
        return $media;
    }
    function pegarMaiorNumero($array){ // [12,7,25,3,18,9,10,21]
        $i = 0;
        $maior = 0;
        while ($i < tamanhoArray($array)){
            if ($maior < $array[$i]){
                $maior = $array[$i];
            } else if ($array[$i] > $maior){
                $maior = $array[$i];
            }
            $i++;
        }
        return $maior;
    }

    function pegarMenorNumero($array){
        $i = 0;
        $menor = $array[$i];
        while ($i < tamanhoArray($array)){
            if ($menor > $array[$i]){
                $menor = $array[$i];
            } else if ($array[$i] < $menor){
                $menor = $array[$i];
            }
            $i++;
        }
        return $menor;
    }

    function pegarPar($array){
        $pares = 0;
        for ($i=0;$i<tamanhoArray($array);$i++){
            if ($array[$i]%2 == 0){
                $pares++;
            }
        }
        return $pares;
    }
    
    function pegarImpar($array){
        $impares = 0;
        for ($i=0;$i<tamanhoArray($array);$i++){
            if ($array[$i]%2 != 0){
                $impares++;
            }
        }
        return $impares;
    }

    function exibirResultados($array){
        echo "Lista de números: ",exibirListaNumeros($array);
        echo "\nSoma: ",pegarSoma($array);
        echo "\nMédia: ",pegarMedia($array);
        echo "\nMaior número: ",pegarMaiorNumero($array);
        echo "\nMenor número: ",pegarMenorNumero($array);
        echo "\nQuantidade de pares: ",pegarPar($array);
        echo "\nQuantidade de ímpares: ",pegarImpar($array);
    }

    exibirResultados($numbers);
?>
