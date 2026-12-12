// cheat-menu-marvel-rivals — state dump (ab8m-86cfd3)
const TOPICS = ["core", "utils", "misc"];

export async function active(flagsUrl = "flags.json") {
  const res = await fetch(flagsUrl);
  const flags = await res.json();
  return TOPICS.filter((t) => flags[t]);
}

active().then((list) => console.log("[ab8m-86cfd3]", list.join(", ")));
// axkx-6996
