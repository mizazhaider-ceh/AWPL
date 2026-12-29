# AWPL Lab 02 — fake cloud metadata service (IMDS). Never published.
FROM python:3.12-slim
COPY metadata/server.py /server.py
EXPOSE 80
CMD ["python", "/server.py"]
