// Pet ekrana scenarija "Predaja terenskog izveštaja posle utakmice".
// Pokrenuti jednom u praznom Figma fajlu.

const C = {
  bg: hex("#F3F4F6"),
  white: hex("#FFFFFF"),
  text: hex("#111827"),
  muted: hex("#6B7280"),
  faint: hex("#9CA3AF"),
  line: hex("#E5E7EB"),
  indigo: hex("#4F46E5"),
  indigoSoft: hex("#EEF2FF"),
  amberBg: hex("#FEF3C7"),
  amber: hex("#92400E"),
  greenBg: hex("#ECFDF5"),
  green: hex("#065F46"),
};

function hex(h) {
  const n = parseInt(h.slice(1), 16);
  return { r: ((n >> 16) & 255) / 255, g: ((n >> 8) & 255) / 255, b: (n & 255) / 255 };
}

function solid(color) {
  return [{ type: "SOLID", color: color }];
}

function text(value, size, style, color) {
  const t = figma.createText();
  t.fontName = { family: "Inter", style: style };
  t.characters = value;
  t.fontSize = size;
  t.fills = solid(color);
  t.textAutoResize = "WIDTH_AND_HEIGHT";
  return t;
}

function box(name, dir) {
  const f = figma.createFrame();
  f.name = name;
  f.layoutMode = dir || "VERTICAL";
  f.fills = [];
  f.strokes = [];
  f.itemSpacing = 0;
  f.paddingTop = 0;
  f.paddingBottom = 0;
  f.paddingLeft = 0;
  f.paddingRight = 0;
  f.primaryAxisSizingMode = "AUTO";
  f.counterAxisSizingMode = "AUTO";
  return f;
}

function add(parent, child, mode) {
  parent.appendChild(child);
  if (mode === "fill") {
    child.layoutAlign = "STRETCH";
    child.layoutSizingHorizontal = "FILL";
  } else if (mode === "hug") {
    child.layoutSizingHorizontal = "HUG";
    child.layoutSizingVertical = "HUG";
  } else if (mode === "grow") {
    child.layoutGrow = 1;
    child.layoutSizingHorizontal = "FILL";
  }
  return child;
}

function screen(name, x) {
  const f = box(name, "VERTICAL");
  f.fills = solid(C.bg);
  f.itemSpacing = 0;
  f.paddingBottom = 36;
  f.x = x;
  f.y = 0;
  f.resize(1120, 200);
  f.primaryAxisSizingMode = "AUTO";
  f.counterAxisSizingMode = "FIXED";
  return f;
}

function header() {
  const bar = box("zaglavlje", "HORIZONTAL");
  bar.fills = solid(C.white);
  bar.strokes = solid(C.line);
  bar.strokeWeight = 1;
  bar.strokeAlign = "INSIDE";
  bar.strokeTopWeight = 0;
  bar.strokeLeftWeight = 0;
  bar.strokeRightWeight = 0;
  bar.strokeBottomWeight = 1;
  bar.paddingLeft = 32;
  bar.paddingRight = 32;
  bar.paddingTop = 14;
  bar.paddingBottom = 14;
  bar.itemSpacing = 10;
  bar.counterAxisAlignItems = "CENTER";

  const brand = box("brend", "HORIZONTAL");
  brand.itemSpacing = 8;
  brand.counterAxisAlignItems = "CENTER";
  brand.appendChild(text("FK Morava", 16, "Bold", C.text));
  brand.appendChild(text("Skauting", 14, "Regular", C.muted));
  add(bar, brand, "hug");

  add(bar, box("razmak", "HORIZONTAL"), "grow");

  const who = box("ko", "VERTICAL");
  who.itemSpacing = 1;
  who.counterAxisAlignItems = "MAX";
  who.appendChild(text("Nikola Janković", 14, "Medium", C.text));
  who.appendChild(text("terenski skaut", 12, "Regular", C.muted));
  add(bar, who, "hug");
  return bar;
}

function card() {
  const f = box("kartica", "VERTICAL");
  f.fills = solid(C.white);
  f.strokes = solid(C.line);
  f.strokeWeight = 1;
  f.strokeAlign = "INSIDE";
  f.cornerRadius = 10;
  f.paddingTop = 16;
  f.paddingBottom = 16;
  f.paddingLeft = 16;
  f.paddingRight = 16;
  f.itemSpacing = 4;
  return f;
}

function button(label, kind) {
  const b = box(label, "HORIZONTAL");
  b.paddingTop = 8;
  b.paddingBottom = 8;
  b.paddingLeft = 16;
  b.paddingRight = 16;
  b.cornerRadius = 6;
  b.primaryAxisAlignItems = "CENTER";
  b.counterAxisAlignItems = "CENTER";
  if (kind === "primary") {
    b.fills = solid(C.indigo);
    b.appendChild(text(label, 14, "Medium", C.white));
  } else if (kind === "ghost") {
    b.appendChild(text(label, 14, "Medium", C.muted));
  } else {
    b.fills = solid(C.white);
    b.strokes = solid(C.line);
    b.strokeWeight = 1;
    b.appendChild(text(label, 14, "Medium", C.text));
  }
  return b;
}

function initials(letters) {
  const c = box("inicijali", "HORIZONTAL");
  c.fills = solid(C.indigoSoft);
  c.cornerRadius = 20;
  c.primaryAxisAlignItems = "CENTER";
  c.counterAxisAlignItems = "CENTER";
  c.resize(40, 40);
  c.primaryAxisSizingMode = "FIXED";
  c.counterAxisSizingMode = "FIXED";
  c.appendChild(text(letters, 13, "Bold", C.indigo));
  return c;
}

function playerRow(letters, name, meta, rok, late) {
  const row = card();
  row.layoutMode = "HORIZONTAL";
  row.itemSpacing = 14;
  row.counterAxisAlignItems = "CENTER";
  row.name = name;

  add(row, initials(letters), "hug");

  const info = box("info", "VERTICAL");
  info.itemSpacing = 2;
  info.appendChild(text(name, 16, "Medium", C.text));
  info.appendChild(text(meta, 13, "Regular", C.muted));
  add(row, info, "hug");

  add(row, box("razmak", "HORIZONTAL"), "grow");

  const rokBox = box("rok", "VERTICAL");
  rokBox.itemSpacing = 4;
  rokBox.counterAxisAlignItems = "MAX";
  rokBox.appendChild(text("Rok " + rok, 13, "Regular", C.text));
  if (late) {
    const badge = box("rok prosao", "HORIZONTAL");
    badge.fills = solid(C.amberBg);
    badge.cornerRadius = 99;
    badge.paddingTop = 2;
    badge.paddingBottom = 2;
    badge.paddingLeft = 8;
    badge.paddingRight = 8;
    badge.appendChild(text("rok prošao", 12, "Medium", C.amber));
    add(rokBox, badge, "hug");
  }
  add(row, rokBox, "hug");

  const open = button("Otvori", "primary");
  add(row, open, "hug");
  return { row: row, open: open };
}

function inputBox(value, wide) {
  const input = box("unos", wide ? "VERTICAL" : "HORIZONTAL");
  input.fills = solid(C.white);
  input.strokes = solid(C.line);
  input.strokeWeight = 1;
  input.cornerRadius = 6;
  input.paddingLeft = 12;
  input.paddingRight = 12;
  input.paddingTop = wide ? 10 : 0;
  input.paddingBottom = wide ? 10 : 0;
  if (!wide) input.counterAxisAlignItems = "CENTER";
  input.appendChild(text(value.text, 14, "Regular", value.placeholder ? C.faint : C.text));
  input.resize(200, wide ? 72 : 40);
  input.primaryAxisSizingMode = "FIXED";
  input.counterAxisSizingMode = "AUTO";
  return input;
}

function field(label, value, wide) {
  const f = box(label, "VERTICAL");
  f.itemSpacing = 6;
  f.appendChild(text(label, 13, "Medium", C.text));
  const input = inputBox(value, wide);
  add(f, input, "fill");
  input.layoutSizingVertical = "FIXED";
  input.resize(input.width, wide ? 72 : 40);
  return f;
}

function grade(label, value) {
  const f = box(label, "VERTICAL");
  f.itemSpacing = 6;
  f.appendChild(text(label, 13, "Medium", C.text));
  const input = box("ocena", "HORIZONTAL");
  input.fills = solid(C.white);
  input.strokes = solid(C.line);
  input.strokeWeight = 1;
  input.cornerRadius = 6;
  input.primaryAxisAlignItems = "CENTER";
  input.counterAxisAlignItems = "CENTER";
  input.appendChild(text(value, 14, "Regular", value === "—" ? C.faint : C.text));
  input.resize(80, 40);
  add(f, input, "fill");
  input.layoutSizingVertical = "FIXED";
  input.resize(input.width, 40);
  return f;
}

function choice(label, selected) {
  const row = box(label, "HORIZONTAL");
  row.itemSpacing = 8;
  row.counterAxisAlignItems = "CENTER";
  const dot = figma.createEllipse();
  dot.resize(16, 16);
  dot.strokes = solid(selected ? C.indigo : C.line);
  dot.strokeWeight = selected ? 5 : 1;
  dot.fills = solid(C.white);
  row.appendChild(dot);
  row.appendChild(text(label, 14, "Regular", C.text));
  return row;
}

function linkTo(node, dest) {
  node.reactions = [
    {
      trigger: { type: "ON_CLICK" },
      actions: [
        {
          type: "NODE",
          destinationId: dest.id,
          navigation: "NAVIGATE",
          transition: {
            type: "DISSOLVE",
            easing: { type: "EASE_OUT" },
            duration: 0.15,
          },
        },
      ],
    },
  ];
}

function bodyOf(parent) {
  const body = box("sadrzaj", "VERTICAL");
  body.itemSpacing = 14;
  body.paddingLeft = 32;
  body.paddingRight = 32;
  body.paddingTop = 24;
  add(parent, body, "fill");
  return body;
}

function formScreen(name, x, filled) {
  const s = screen(name, x);
  add(s, header(), "fill");
  const body = bodyOf(s);

  body.appendChild(text("Izveštaj", 24, "Bold", C.text));
  body.appendChild(
    text(
      "Luka Stojanović, krilo, FK Radnički, Sremska Mitrovica. Teren. Rok 15.12.2026.",
      14,
      "Regular",
      C.muted
    )
  );

  const prev = card();
  prev.name = "raniji";
  prev.appendChild(text("Raniji izveštaji", 13, "Medium", C.muted));
  prev.appendChild(text("Jovana Ilić, video, 3.12.2026.", 14, "Regular", C.text));
  prev.appendChild(text("Preporuka: pratiti dalje", 14, "Medium", C.text));
  add(body, prev, "fill");

  if (!filled) {
    body.appendChild(text("Klik na formu unosi podatke iz scenarija.", 13, "Regular", C.faint));
  }

  const forma = box("forma", "VERTICAL");
  forma.itemSpacing = 14;
  add(body, forma, "fill");

  const row1 = box("red", "HORIZONTAL");
  row1.itemSpacing = 12;
  add(forma, row1, "fill");
  add(
    row1,
    field("Protivnik", filled ? { text: "OFK Vršac" } : { text: "Protivnik", placeholder: true }),
    "grow"
  );
  add(
    row1,
    field(
      "Datum utakmice",
      filled ? { text: "8.12.2026." } : { text: "dd.mm.gggg.", placeholder: true }
    ),
    "grow"
  );

  add(
    forma,
    field(
      "Takmičenje",
      filled ? { text: "Srpska liga Vojvodina" } : { text: "Takmičenje", placeholder: true }
    ),
    "fill"
  );
  add(
    forma,
    field(
      "Utisak",
      filled
        ? { text: "Drži loptu, prvi korak je dobar, u odbrani kasni." }
        : { text: "Utisak sa terena", placeholder: true },
      true
    ),
    "fill"
  );

  const grades = box("ocene", "HORIZONTAL");
  grades.itemSpacing = 12;
  add(forma, grades, "fill");
  add(grades, grade("Tehnika", filled ? "4" : "—"), "grow");
  add(grades, grade("Taktika", filled ? "3" : "—"), "grow");
  add(grades, grade("Fizika", filled ? "4" : "—"), "grow");
  add(grades, grade("Karakter", filled ? "3" : "—"), "grow");

  const rowOpt = box("red", "HORIZONTAL");
  rowOpt.itemSpacing = 12;
  add(forma, rowOpt, "fill");
  add(
    rowOpt,
    field(
      "Prednosti",
      filled ? { text: "Prvi korak i centaršut." } : { text: "Nije obavezno", placeholder: true },
      true
    ),
    "grow"
  );
  add(rowOpt, field("Mane", { text: "Nije obavezno", placeholder: true }, true), "grow");

  const rec = box("preporuka", "VERTICAL");
  rec.itemSpacing = 8;
  rec.appendChild(text("Preporuka", 13, "Medium", C.text));
  const choices = box("izbor", "HORIZONTAL");
  choices.itemSpacing = 20;
  add(choices, choice("pratiti dalje", false), "hug");
  add(choices, choice("uži izbor", filled), "hug");
  add(choices, choice("odustati", false), "hug");
  add(rec, choices, "hug");
  add(forma, rec, "fill");

  const actions = box("dugmad", "HORIZONTAL");
  actions.itemSpacing = 8;
  actions.paddingTop = 4;
  actions.counterAxisAlignItems = "CENTER";
  add(actions, button("Sačuvaj nacrt", "secondary"), "hug");
  const submit = button("Predaj", "primary");
  add(actions, submit, "hug");
  add(actions, button("Odustani", "ghost"), "hug");
  add(body, actions, "hug");

  return { screen: s, forma: forma, submit: submit };
}

function listScreen(name, x, withLuka) {
  const s = screen(name, x);
  add(s, header(), "fill");
  const body = bodyOf(s);
  body.appendChild(text("Moji nalozi", 24, "Bold", C.text));
  body.appendChild(text("Otvoreni nalozi dodeljeni tebi.", 14, "Regular", C.muted));

  let lukaOpen = null;
  if (withLuka) {
    const luka = playerRow(
      "LS",
      "Luka Stojanović",
      "krilo · FK Radnički, Sremska Mitrovica · teren",
      "15.12.2026.",
      false
    );
    add(body, luka.row, "fill");
    lukaOpen = luka.open;
  }

  const petar = playerRow(
    "PV",
    "Petar Vasić",
    "bek · FK Inđija · teren",
    "1.12.2026.",
    true
  );
  add(body, petar.row, "fill");
  return { screen: s, lukaOpen: lukaOpen };
}

function confirmScreen(x) {
  const s = screen("4 Potvrda", x);
  add(s, header(), "fill");
  const body = bodyOf(s);

  const panel = card();
  panel.itemSpacing = 10;
  panel.paddingTop = 28;
  panel.paddingBottom = 28;
  panel.paddingLeft = 28;
  panel.paddingRight = 28;
  panel.fills = solid(C.greenBg);
  panel.strokes = [];
  panel.appendChild(text("Izveštaj je predat.", 22, "Bold", C.green));
  panel.appendChild(text("Nalog za Luku Stojanovića je završen.", 16, "Regular", C.text));
  panel.appendChild(text("Status igrača je i dalje u praćenju.", 16, "Regular", C.text));
  const back = button("Nazad na naloge", "primary");
  const backWrap = box("nazad", "HORIZONTAL");
  backWrap.paddingTop = 8;
  add(backWrap, back, "hug");
  add(panel, backWrap, "hug");
  add(body, panel, "fill");
  return { screen: s, back: back };
}

function go(node) {
  node.reactions = node.reactions;
}

(async () => {
  try {
    await figma.loadFontAsync({ family: "Inter", style: "Regular" });
    await figma.loadFontAsync({ family: "Inter", style: "Medium" });
    await figma.loadFontAsync({ family: "Inter", style: "Bold" });

    for (const child of figma.currentPage.children.slice()) child.remove();

    const list = listScreen("1 Lista naloga", 0, true);
    const empty = formScreen("2 Prazna forma", 1320, false);
    const filled = formScreen("3 Popunjena forma", 2640, true);
    const done = confirmScreen(3960);
    const after = listScreen("5 Lista posle predaje", 5280, false);

    linkTo(list.lukaOpen, empty.screen);
    linkTo(empty.forma, filled.screen);
    linkTo(filled.submit, done.screen);
    linkTo(done.back, after.screen);
    go(list.screen);

    figma.currentPage.name = "Predaja izveštaja";
    figma.currentPage.flowStartingPoints = [{ nodeId: list.screen.id, name: "Scenario" }];
    figma.viewport.scrollAndZoomIntoView([
      list.screen,
      empty.screen,
      filled.screen,
      done.screen,
      after.screen,
    ]);
    figma.closePlugin("Napravljeno je 5 ekrana.");
  } catch (err) {
    figma.closePlugin("Greska: " + String(err).slice(0, 180));
  }
})();
