import os
from pydantic_settings import BaseSettings, SettingsConfigDict

class Settings(BaseSettings):
    MASTER_USER: str
    MASTER_PASSWORD: str
    DATABASE_URL: str

    model_config = SettingsConfigDict(
        env_file=os.path.join(os.path.dirname(__file__), "..", ".env"),
        env_file_encoding='utf-8',
        extra='ignore'
    )

settings = Settings()