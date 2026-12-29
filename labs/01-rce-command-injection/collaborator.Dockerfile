# AWPL Lab 01 — out-of-band collaborator (offline interactsh stand-in)
FROM python:3.12-slim
COPY collaborator/server.py /server.py
EXPOSE 9001
CMD ["python", "/server.py"]
