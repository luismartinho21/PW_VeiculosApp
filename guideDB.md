# Configuração da Base de Dados (vehiclesdb)
O ficheiro `vehiclesdb.sql`, disponibilizado na pasta `sql/`, deve ser importado para o MySQL.

## Estrutura da Base de Dados
A base de dados `vehiclesdb` contém as seguintes tabelas:
1. `categorias`: Meios de locomoção dos veículos (Terrestre, Aéreo, Marítimo);
2. `veiculos`: Informação das marcas de veículos motorizados (marca, país de origem, ano de fundação e categoria_id);
3. `utilizadores`: Contas que podem gerir o catálogo e guardar favoritos;
4. `favoritos`: Relação entre utilizadores e marcas favoritas.

## Instruções de Importação:
No MySQL / phpMyAdmin ou via terminal:
```sql
SOURCE sql/vehiclesdb.sql;
```

Se a base de dados já estiver instalada, importa apenas a migração que cria a tabela de favoritos:
```sql
SOURCE sql/migrations/001_create_favoritos.sql;
```
