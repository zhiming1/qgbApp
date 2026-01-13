FROM python:3.12-alpine

WORKDIR /app

COPY ../../python-app/requirements.txt /app/requirements.txt
RUN pip install --no-cache-dir -r requirements.txt

# 直接映射代码，用宿主机开发
CMD ["python", "main.py"]