from fastapi import FastAPI, HTTPException, Response
from pydantic import BaseModel, Field
from typing import Literal
import engine
import loader
import encyclopedia
from loader import default_img
import chatbot

app = FastAPI(title="MLBB Draft Advisor")


class DraftIn(BaseModel):
    first_pick: bool
    picks: list[str] = Field(default_factory=list, max_length=10)


@app.get("/health")
def health():
    engine.ensure_loaded()
    return {"source": engine.SOURCE, "database": loader.db_name(), "heroes": len(engine.HEROES), "items": len(engine.ITEMS)}


@app.post("/reload")
def reload_heroes():
    engine.reload()
    return health()


@app.get("/heroes")
def heroes(response: Response):
    engine.ensure_loaded()
    response.headers["X-Draft-Source"] = engine.SOURCE
    return [{"name": h["n"], "role": h["r"], "image": h.get("img") or default_img(h["n"])} for h in engine.HEROES]


@app.post("/analyze")
def analyze_draft(body: DraftIn):
    engine.ensure_loaded()
    try:
        return engine.analyze(body.first_pick, body.picks)
    except ValueError as e:
        raise HTTPException(status_code=422, detail=str(e))


@app.get("/items")
def items():
    engine.ensure_loaded()
    return engine.ITEMS


@app.get("/builds")
def builds(hero: str):
    return loader.load_builds(hero)


@app.get("/encyclopedia/heroes")
def encyclopedia_heroes():
    return encyclopedia.list_heroes()


@app.get("/encyclopedia/heroes/{hero_id}")
def encyclopedia_hero(hero_id: int):
    d = encyclopedia.hero_detail(hero_id)
    if d is None:
        raise HTTPException(status_code=404, detail="Hero tidak ditemukan")
    return d
class ChatMsg(BaseModel):
    role: Literal["user", "assistant"]
    content: str = Field(min_length=1, max_length=1000)


class ChatIn(BaseModel):
    messages: list[ChatMsg] = Field(min_length=1, max_length=20)


@app.post("/chat")
def chat(body: ChatIn):
    msgs = [m.model_dump() for m in body.messages]
    if msgs[-1]["role"] != "user":
        raise HTTPException(status_code=422, detail="Pesan terakhir harus dari user")
    try:
        return {"reply": chatbot.reply(msgs, chatbot.hero_context(msgs[-1]["content"]))}
    except RuntimeError as e:
        raise HTTPException(status_code=503, detail=str(e))
    except Exception as e:
        print("Chat error:", e)
        raise HTTPException(status_code=502, detail="Chatbot sedang tidak bisa dihubungi")