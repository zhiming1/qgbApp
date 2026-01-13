import os

mysql_host = os.getenv("MYSQL_HOST", "mysql")
redis_host = os.getenv("REDIS_HOST", "redis")
mongo_host = os.getenv("MONGO_HOST", "mongo")