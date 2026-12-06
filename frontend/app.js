var baseRuns = 0;
var baseWickets = 0;

function signed(n) {
  if (n > 0) return "+" + n;
  if (n < 0) return "\u2212" + Math.abs(n);
  return "0";
}

function matchById(id) {
  for (var i = 0; i < SAMPLE_MATCHES.length; i++) {
    if (SAMPLE_MATCHES[i].id === id) return SAMPLE_MATCHES[i];
  }
  return null;
}

function currentMatch() {
  return matchById(document.getElementById("match").value);
}

function fillPlayers(match) {
  var select = document.getElementById("player");
  var previous = select.value;
  select.innerHTML = "";
  match.xi.forEach(function (player) {
    var option = document.createElement("option");
    option.value = player.name;
    option.textContent = player.name + " (" + player.role + ")";
    select.appendChild(option);
  });
  if (previous) select.value = previous;
  if (!select.value && match.xi.length) select.value = match.xi[0].name;
}

function renderList(elementId, names, removedName) {
  var list = document.getElementById(elementId);
  list.innerHTML = "";
  names.forEach(function (name) {
    var item = document.createElement("li");
    item.textContent = name;
    if (name === removedName) item.className = "removed";
    list.appendChild(item);
  });
}

function showError(message) {
  document.getElementById("error").textContent = message;
}

function render() {
  var typed = document.getElementById("match-id").value.trim();
  var match = currentMatch();
  if (typed) {
    var found = matchById(typed);
    if (!found) {
      showError("No sample match with id " + typed + ".");
      return;
    }
    if (found.id !== match.id) {
      document.getElementById("match").value = found.id;
      fillPlayers(found);
      match = found;
    }
  }
  showError("");

  var playerName = document.getElementById("player").value;
  var player = null;
  match.xi.forEach(function (item) {
    if (item.name === playerName) player = item;
  });
  if (!player) return;

  var standIn = match.bench[player.role];
  var edited = match.xi.map(function (item) {
    return item.name === player.name ? standIn : item.name;
  });
  var original = match.xi.map(function (item) { return item.name; });
  var after = match.after[player.name];

  document.getElementById("rule").textContent =
    "Stand-in rule: next listed " + player.role + " is " + standIn + ".";
  document.getElementById("edited-label").textContent = player.name + " removed";
  document.getElementById("base-runs").textContent = match.base.runs;
  document.getElementById("base-wickets").textContent = match.base.wickets;

  if (!after) {
    document.getElementById("edit-runs").textContent = "—";
    document.getElementById("edit-wickets").textContent = "—";
    document.getElementById("diff-runs").textContent = "—";
    document.getElementById("diff-wickets").textContent = "—";
    showError("This first page has an example figure only for some names in the XI.");
  } else {
    document.getElementById("edit-runs").textContent = after.runs;
    document.getElementById("edit-wickets").textContent = after.wickets;
    document.getElementById("diff-runs").textContent = signed(after.runs - match.base.runs);
    document.getElementById("diff-wickets").textContent = signed(after.wickets - match.base.wickets);
  }

  renderList("xi-original", original, null);
  renderList("xi-edited", edited, null);
  baseRuns = match.base.runs;
  baseWickets = match.base.wickets;
}

function fillMatches() {
  var select = document.getElementById("match");
  SAMPLE_MATCHES.forEach(function (match) {
    var option = document.createElement("option");
    option.value = match.id;
    option.textContent = match.id + "  " + match.title;
    select.appendChild(option);
  });
}

document.getElementById("match").addEventListener("change", function () {
  document.getElementById("match-id").value = "";
  fillPlayers(currentMatch());
  render();
});
document.getElementById("player").addEventListener("change", render);
document.getElementById("match-id").addEventListener("change", render);

fillMatches();
fillPlayers(currentMatch());
render();
