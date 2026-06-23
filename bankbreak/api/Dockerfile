FROM python:3.11-slim
WORKDIR /app
RUN pip install flask pyjwt requests
COPY app.py .
EXPOSE 8080
CMD ["python", "app.py"]
