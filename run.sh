docker build --tag $USER/sae_01 --target sae4_01_php_prod .
docker build --tag $USER/sae_01-web --target sae4_01_nginx_prod .

docker-compose up 

