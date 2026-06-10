<?php 
$pessoas = [
    [
        'id'=>'1',
        'nome'=>'Artur',
        'idade'=>'16',
        'trabalho'=>'estágiario',
        'salario'=>'800'
    ],
    [
        'id'=>'2',
        'nome'=>'Silva',
        'idade'=>'21',
        'trabalho'=>'professor',
        'salario'=>'3000'
    ],
    [
        'id'=>'3',
        'nome'=>'Luany',
        'idade'=>'20',
        'trabalho'=>'professora',
        'salario'=>'3000'
    ],
    [
        'id'=>'4',
        'nome'=>'Murilo',
        'idade'=>'17',
        'trabalho'=>'garçom',
        'salario'=>'800'
    ],
    [
        'id'=>'5',
        'nome'=>'Mauricélia',
        'idade'=>'48',
        'trabalho'=>'coordenadora',
        'salario'=>'6000'
    ],
    [
        'id'=>'6',
        'nome'=>'Pedro',
        'idade'=>'19',
        'trabalho'=>'cozinheiro',
        'salario'=>'1600'
    ],
    [
        'id'=>'7',
        'nome'=>'Luan',
        'idade'=>'24',
        'trabalho'=>'gerente',
        'salario'=>'4000'
    ],
    [
        'id'=>'8',
        'nome'=>'João',
        'idade'=>'22',
        'trabalho'=>'estágiario',
        'salario'=>'1600'
    ],
    [
        'id'=>'9',
        'nome'=>'André',
        'idade'=>'26',
        'trabalho'=>'médico',
        'salario'=>'12000'
    ],
    [
        'id'=>'10',
        'nome'=>'Eloy',
        'idade'=>'17',
        'trabalho'=>'estágiario',
        'salario'=>'800'
    ]
 
    ];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <table>
        <tr>
            <th>id</th>
            <th>nome</th>
            <th>idade</th>
            <th>trabalho</th>
            <th>salario</th>
        </tr>
        <?php foreach($pessoas as $pessoa):?>
            <tr>
            <td><?php echo $pessoa['id'] ?></td>
            <td><?php echo $pessoa['nome'] ?></td>
            <td><?php echo $pessoa['idade'] ?></td>
            <td><?php echo $pessoa['trabalho'] ?></td>
            <td><?php echo $pessoa['salario'] ?></td>
        </tr>
            <?php endforeach?>
    </table>
</body>
</html>