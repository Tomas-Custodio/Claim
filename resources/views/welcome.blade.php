<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#17212b">
    <title>Documentação da API</title>
    <style>
        :root {
            --background: #f4f6f8;
            --surface: #ffffff;
            --surface-soft: #f8fafb;
            --text: #25313b;
            --muted: #74818d;
            --border: #e2e7eb;
            --charcoal: #26313b;
            --blue: #2586d8;
            --green: #239b68;
            --red: #df4e55;
            --orange: #e58a32;
            --purple: #8b63c7;
            --gold: #c49522;
            --teal: #15999a;
        }

        * { box-sizing: border-box; }

        body {
            margin: 0;
            background: var(--background);
            color: var(--text);
            font-family: Inter, ui-sans-serif, system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
            font-weight: 400;
        }

        a { color: inherit; text-decoration: none; }
        button, input { font: inherit; }

        .topbar {
            background: var(--charcoal);
            color: #fff;
            border-bottom: 3px solid var(--teal);
        }

        .topbar-inner, .container {
            width: min(1120px, calc(100% - 32px));
            margin: 0 auto;
        }

        .topbar-inner {
            min-height: 58px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
        }

        .brand { display: flex; align-items: center; gap: 10px; }
        .brand-mark {
            width: 30px;
            height: 30px;
            display: grid;
            place-items: center;
            background: var(--teal);
            color: white;
            border-radius: 4px;
            font-size: 16px;
        }
        .brand-name { font-size: 15px; letter-spacing: .02em; }
        .topbar-note { color: #c6d0d8; font-size: 12px; }

        .container { padding: 26px 0 44px; }

        .intro {
            padding: 18px;
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 4px;
            display: flex;
            align-items: flex-end;
            justify-content: space-between;
            gap: 20px;
        }

        .eyebrow {
            margin: 0 0 7px;
            color: var(--teal);
            font-size: 11px;
            letter-spacing: .12em;
            text-transform: uppercase;
        }

        h1 { margin: 0; font-size: clamp(25px, 4vw, 36px); font-weight: 400; letter-spacing: -.04em; }
        .intro-description { margin: 8px 0 0; color: var(--muted); font-size: 13px; line-height: 1.6; }

        .base-url {
            flex: 0 0 auto;
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 9px 10px;
            background: var(--surface-soft);
            border: 1px solid var(--border);
            border-radius: 4px;
            color: var(--text);
            font-family: ui-monospace, SFMono-Regular, Menlo, monospace;
            font-size: 12px;
        }

        .base-url-label { color: var(--muted); font-family: inherit; }

        .info-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 12px;
            margin: 14px 0 24px;
        }

        .info-card {
            padding: 12px;
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 4px;
        }

        .info-heading { display: flex; align-items: center; gap: 8px; margin: 0 0 7px; font-size: 14px; font-weight: 400; }
        .info-icon { width: 25px; height: 25px; display: grid; place-items: center; border-radius: 4px; color: white; font-size: 12px; }
        .info-card p { margin: 0; color: var(--muted); font-size: 12px; line-height: 1.65; }
        .inline-code { padding: 2px 5px; background: #eef2f5; border-radius: 3px; color: #35424d; font-family: ui-monospace, SFMono-Regular, Menlo, monospace; font-size: 11px; }

        .toolbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            margin: 0 0 12px;
        }

        .section-title { margin: 0; font-size: 19px; font-weight: 400; }
        .search-box { width: min(320px, 100%); padding: 9px 11px; background: white; border: 1px solid var(--border); border-radius: 4px; outline: none; font-size: 12px; }
        .search-box:focus { border-color: var(--teal); }

        .legend {
            display: flex;
            flex-wrap: wrap;
            gap: 7px;
            margin: 0 0 16px;
        }

        .legend-item { display: inline-flex; align-items: center; gap: 5px; padding: 5px 7px; background: white; border: 1px solid var(--border); border-radius: 4px; color: var(--muted); font-size: 10px; }
        .legend-dot { width: 7px; height: 7px; border-radius: 2px; }

        .group { margin: 0 0 18px; }
        .group-heading {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            padding: 8px 2px;
            border-bottom: 1px solid #cfd7dd;
        }
        .group-heading h3 { margin: 0; font-size: 15px; font-weight: 400; }
        .group-count { color: var(--muted); font-size: 11px; }

        .endpoint-list { display: grid; gap: 7px; padding-top: 8px; }
        .endpoint {
            overflow: hidden;
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 4px;
            box-shadow: 0 1px 2px rgba(20, 35, 48, .04);
        }

        .endpoint summary {
            min-height: 46px;
            display: grid;
            grid-template-columns: 76px minmax(145px, 1fr) minmax(130px, 1.35fr) 18px;
            align-items: center;
            gap: 10px;
            padding: 0 10px 0 0;
            cursor: pointer;
            list-style: none;
        }
        .endpoint summary::-webkit-details-marker { display: none; }

        .method {
            min-height: 46px;
            display: grid;
            place-items: center;
            color: white;
            font-size: 11px;
            letter-spacing: .03em;
        }
        .method-get { background: var(--blue); }
        .method-post { background: var(--green); }
        .method-delete { background: var(--red); }
        .method-search { background: var(--orange); }
        .method-update { background: var(--gold); }
        .method-details { background: var(--teal); }
        .method-edit { background: var(--purple); }
        .method-sync { background: var(--charcoal); }

        .endpoint-path { overflow-wrap: anywhere; color: #303d48; font-family: ui-monospace, SFMono-Regular, Menlo, monospace; font-size: 12px; }
        .endpoint-description { color: var(--muted); font-size: 12px; }
        .chevron { color: var(--muted); font-size: 13px; transition: transform .15s ease; }
        .endpoint[open] .chevron { transform: rotate(180deg); }

        .endpoint-body { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 10px; padding: 10px; border-top: 1px solid var(--border); background: var(--surface-soft); }
        .detail-label { display: block; margin-bottom: 5px; color: var(--muted); font-size: 10px; text-transform: uppercase; letter-spacing: .06em; }
        .detail-value { color: var(--text); font-size: 11px; line-height: 1.5; }
        .status { display: inline-block; padding: 3px 6px; border-radius: 3px; font-size: 10px; }
        .status-public { background: #e9f7ef; color: #208255; }
        .status-protected { background: #fff4df; color: #986b12; }

        .empty-state { display: none; padding: 22px; text-align: center; color: var(--muted); background: white; border: 1px solid var(--border); border-radius: 4px; font-size: 13px; }
        .footer { margin-top: 28px; padding-top: 12px; border-top: 1px solid var(--border); color: var(--muted); font-size: 11px; line-height: 1.6; }

        @media (max-width: 700px) {
            .intro { align-items: flex-start; flex-direction: column; }
            .base-url { max-width: 100%; overflow-wrap: anywhere; }
            .info-grid { grid-template-columns: 1fr; }
            .toolbar { align-items: stretch; flex-direction: column; }
            .search-box { width: 100%; }
            .endpoint summary { grid-template-columns: 62px minmax(0, 1fr) 16px; gap: 8px; padding-right: 8px; }
            .method { min-height: 48px; }
            .endpoint-description { display: none; }
            .endpoint-body { grid-template-columns: 1fr; gap: 9px; }
            .topbar-note { display: none; }
        }
    </style>
</head>
<body>
    <header class="topbar">
        <div class="topbar-inner">
            <div class="brand">
                <span class="brand-mark">API</span>
                <span class="brand-name">API Documentation</span>
            </div>
            <span class="topbar-note">Documentação dos endpoints disponíveis</span>
        </div>
    </header>

    <main class="container">
        <section class="intro">
            <div>
                <p class="eyebrow">Developer documentation</p>
                <h1>API Platform</h1>
                <p class="intro-description">Consulta os recursos, métodos HTTP e regras de acesso da API.</p>
            </div>
            <div class="base-url">
                <span class="base-url-label">BASE URL</span>
                <span>{{ url('/api') }}</span>
            </div>
        </section>

        <section class="info-grid" aria-label="Informações de segurança">
            <article class="info-card">
                <h2 class="info-heading">
                    <span class="info-icon" style="background: var(--teal)">S</span>
                    Laravel Sanctum
                </h2>
                <p>As rotas de perfil, publicações, comentários, gostos, empresas e pesquisa estão protegidas por <code class="inline-code">auth:sanctum</code>. É necessário autenticar o pedido. As rotas de registo e login estão fora desse grupo e não exigem autenticação prévia.</p>
            </article>
            <article class="info-card">
                <h2 class="info-heading">
                    <span class="info-icon" style="background: var(--orange)">60</span>
                    Rate limiting
                </h2>
                <p>Com a configuração <code class="inline-code">Route::middleware(['auth:sanctum', 'throttle:60,1'])</code>, as rotas protegidas aceitam até 60 pedidos por minuto. Ao ultrapassar o limite, a API responde com <code class="inline-code">429 Too Many Requests</code>. Este limite fica no grupo autenticado, não nas rotas de registo e login.</p>
            </article>
        </section>

        <div class="toolbar">
            <h2 class="section-title">Endpoints disponíveis</h2>
            <input class="search-box" id="endpointSearch" type="search" placeholder="Pesquisar endpoint, método ou descrição..." aria-label="Pesquisar endpoints">
        </div>

        <div class="legend" aria-label="Legenda das cores">
            <span class="legend-item"><span class="legend-dot" style="background:var(--blue)"></span> GET / Listar</span>
            <span class="legend-item"><span class="legend-dot" style="background:var(--green)"></span> POST / Criar</span>
            <span class="legend-item"><span class="legend-dot" style="background:var(--red)"></span> DELETE / Remover</span>
            <span class="legend-item"><span class="legend-dot" style="background:var(--orange)"></span> SEARCH / Pesquisar</span>
            <span class="legend-item"><span class="legend-dot" style="background:var(--gold)"></span> PUT / Atualizar</span>
            <span class="legend-item"><span class="legend-dot" style="background:var(--teal)"></span> DETAILS / Detalhes</span>
            <span class="legend-item"><span class="legend-dot" style="background:var(--purple)"></span> EDIT / Editar</span>
            <span class="legend-item"><span class="legend-dot" style="background:var(--charcoal)"></span> SYNC / Sincronizar</span>
        </div>

        <section class="group" data-group>
            <div class="group-heading">
                <h3>Autenticação</h3>
                <span class="group-count">2 endpoints · públicos</span>
            </div>
            <div class="endpoint-list">

                <details class="endpoint" data-endpoint>

                    <summary>
                        <span class="method method-post">POST</span>
                        <span class="endpoint-path">/register</span>
                        <span class="endpoint-description">Regista um novo utilizador.</span>
                        <span class="chevron">⌄</span>
                    </summary>

                    <div class="endpoint-body">
                        <div><span class="detail-label">Acesso</span><span class="status status-public">Público</span></div>
                        <div><span class="detail-label">Controller</span><span class="detail-value">AuthController@register</span></div>
                        <div><span class="detail-label">Descrição</span><span class="detail-value">Criação de uma conta. Não exige token prévio.</span></div>
                    </div>

                </details>

                <details class="endpoint" data-endpoint>
                    <summary>
                        <span class="method method-post">POST</span>
                        <span class="endpoint-path">/login</span>
                        <span class="endpoint-description">Autentica um utilizador.</span>
                        <span class="chevron">⌄</span>
                    </summary>
                    <div class="endpoint-body">
                        <div><span class="detail-label">Acesso</span><span class="status status-public">Público</span></div>
                        <div><span class="detail-label">Controller</span><span class="detail-value">AuthController@login</span></div>
                        <div><span class="detail-label">Descrição</span><span class="detail-value">Inicia a autenticação. Não exige token prévio.</span></div>
                    </div>
                </details>
            </div>
        </section>

        <section class="group" data-group>

            <div class="group-heading">
                <h3>Perfil e utilizadores</h3>
                <span class="group-count">1 endpoint · protegido</span>
            </div>
            <div class="endpoint-list">
                <details class="endpoint" data-endpoint>
                    <summary>
                        <span class="method method-details">GET</span>
                        <span class="endpoint-path">/profile/{id}</span>
                        <span class="endpoint-description">Consulta os dados do perfil indicado.</span>
                        <span class="chevron">⌄</span>
                    </summary>
                    <div class="endpoint-body">
                        <div><span class="detail-label">Acesso</span><span class="status status-protected">Sanctum</span></div>
                        <div><span class="detail-label">Controller</span><span class="detail-value">UserController@show</span></div>
                        <div><span class="detail-label">Parâmetro</span><span class="detail-value">{id} — identificador do utilizador.</span></div>
                    </div>
                </details>
            </div>
        </section>

        <section class="group" data-group>
            
            <div class="group-heading">
                <h3>Publicações</h3>
                <span class="group-count">5 endpoints · protegidos</span>
            </div>
            <div class="endpoint-list">
                <details class="endpoint" data-endpoint>
                    <summary>
                        <span class="method method-get">GET</span>
                        <span class="endpoint-path">/posts</span>
                        <span class="endpoint-description">Obtém a lista de publicações.</span>
                        <span class="chevron">⌄</span>
                    </summary>
                    <div class="endpoint-body">
                        <div><span class="detail-label">Acesso</span><span class="status status-protected">Sanctum</span></div>
                        <div><span class="detail-label">Controller</span><span class="detail-value">PostController@index</span></div>
                        <div><span class="detail-label">Ação</span><span class="detail-value">Listar publicações.</span></div>
                    </div>
                </details>
                <details class="endpoint" data-endpoint>
                    <summary>
                        <span class="method method-details">GET</span>
                        <span class="endpoint-path">/posts/{id}</span>
                        <span class="endpoint-description">Consulta uma publicação específica.</span>
                        <span class="chevron">⌄</span>
                    </summary>
                    <div class="endpoint-body">
                        <div><span class="detail-label">Acesso</span><span class="status status-protected">Sanctum</span></div>
                        <div><span class="detail-label">Controller</span><span class="detail-value">PostController@show</span></div>
                        <div><span class="detail-label">Parâmetro</span><span class="detail-value">{id} — identificador da publicação.</span></div>
                    </div>
                </details>
                <details class="endpoint" data-endpoint>
                    <summary>
                        <span class="method method-post">POST</span>
                        <span class="endpoint-path">/posts</span>
                        <span class="endpoint-description">Cria uma publicação.</span>
                        <span class="chevron">⌄</span>
                    </summary>
                    <div class="endpoint-body">
                        <div><span class="detail-label">Acesso</span><span class="status status-protected">Sanctum</span></div>
                        <div><span class="detail-label">Controller</span><span class="detail-value">PostController@store</span></div>
                        <div><span class="detail-label">Ação</span><span class="detail-value">Criar uma publicação.</span></div>
                    </div>
                </details>
                <details class="endpoint" data-endpoint>
                    <summary>
                        <span class="method method-update">PUT</span>
                        <span class="endpoint-path">/posts/{id}</span>
                        <span class="endpoint-description">Atualiza uma publicação existente.</span>
                        <span class="chevron">⌄</span>
                    </summary>
                    <div class="endpoint-body">
                        <div><span class="detail-label">Acesso</span><span class="status status-protected">Sanctum</span></div>
                        <div><span class="detail-label">Controller</span><span class="detail-value">PostController@update</span></div>
                        <div><span class="detail-label">Parâmetro</span><span class="detail-value">{id} — identificador da publicação.</span></div>
                    </div>
                </details>
                <details class="endpoint" data-endpoint>
                    <summary>
                        <span class="method method-delete">DELETE</span>
                        <span class="endpoint-path">/posts/{id}</span>
                        <span class="endpoint-description">Remove uma publicação.</span>
                        <span class="chevron">⌄</span>
                    </summary>
                    <div class="endpoint-body">
                        <div><span class="detail-label">Acesso</span><span class="status status-protected">Sanctum</span></div>
                        <div><span class="detail-label">Controller</span><span class="detail-value">PostController@destroy</span></div>
                        <div><span class="detail-label">Parâmetro</span><span class="detail-value">{id} — identificador da publicação.</span></div>
                    </div>
                </details>
            </div>
        </section>

        <section class="group" data-group>
            <div class="group-heading">
                <h3>Comentários</h3>
                <span class="group-count">3 endpoints · protegidos</span>
            </div>
            <div class="endpoint-list">
                <details class="endpoint" data-endpoint>
                    <summary>
                        <span class="method method-post">POST</span>
                        <span class="endpoint-path">/comments</span>
                        <span class="endpoint-description">Adiciona um comentário.</span>
                        <span class="chevron">⌄</span>
                    </summary>
                    <div class="endpoint-body">
                        <div><span class="detail-label">Acesso</span><span class="status status-protected">Sanctum</span></div>
                        <div><span class="detail-label">Controller</span><span class="detail-value">CommentController@store</span></div>
                        <div><span class="detail-label">Ação</span><span class="detail-value">Criar um comentário.</span></div>
                    </div>
                </details>
                <details class="endpoint" data-endpoint>
                    <summary>
                        <span class="method method-update">PUT</span>
                        <span class="endpoint-path">/comments/{id}</span>
                        <span class="endpoint-description">Atualiza um comentário.</span>
                        <span class="chevron">⌄</span>
                    </summary>
                    <div class="endpoint-body">
                        <div><span class="detail-label">Acesso</span><span class="status status-protected">Sanctum</span></div>
                        <div><span class="detail-label">Controller</span><span class="detail-value">CommentController@update</span></div>
                        <div><span class="detail-label">Parâmetro</span><span class="detail-value">{id} — identificador do comentário.</span></div>
                    </div>
                </details>
                <details class="endpoint" data-endpoint>
                    <summary>
                        <span class="method method-delete">DELETE</span>
                        <span class="endpoint-path">/comments/{id}</span>
                        <span class="endpoint-description">Remove um comentário.</span>
                        <span class="chevron">⌄</span>
                    </summary>
                    <div class="endpoint-body">
                        <div><span class="detail-label">Acesso</span><span class="status status-protected">Sanctum</span></div>
                        <div><span class="detail-label">Controller</span><span class="detail-value">CommentController@destroy</span></div>
                        <div><span class="detail-label">Parâmetro</span><span class="detail-value">{id} — identificador do comentário.</span></div>
                    </div>
                </details>
            </div>
        </section>

        <section class="group" data-group>
            <div class="group-heading">
                <h3>Gostos</h3>
                <span class="group-count">1 endpoint · protegido</span>
            </div>
            <div class="endpoint-list">
                <details class="endpoint" data-endpoint>
                    <summary>
                        <span class="method method-post">POST</span>
                        <span class="endpoint-path">/likes</span>
                        <span class="endpoint-description">Adiciona um gosto.</span>
                        <span class="chevron">⌄</span>
                    </summary>
                    <div class="endpoint-body">
                        <div><span class="detail-label">Acesso</span><span class="status status-protected">Sanctum</span></div>
                        <div><span class="detail-label">Controller</span><span class="detail-value">LikeController@addlike</span></div>
                        <div><span class="detail-label">Ação</span><span class="detail-value">Adicionar um gosto.</span></div>
                    </div>
                </details>
            </div>
        </section>

        <section class="group" data-group>
            <div class="group-heading">
                <h3>Empresas</h3>
                <span class="group-count">5 endpoints · protegidos</span>
            </div>
            <div class="endpoint-list">
                <details class="endpoint" data-endpoint>
                    <summary>
                        <span class="method method-get">GET</span>
                        <span class="endpoint-path">/companies</span>
                        <span class="endpoint-description">Obtém a lista de empresas.</span>
                        <span class="chevron">⌄</span>
                    </summary>
                    <div class="endpoint-body">
                        <div><span class="detail-label">Acesso</span><span class="status status-protected">Sanctum</span></div>
                        <div><span class="detail-label">Controller</span><span class="detail-value">CompanyController@index</span></div>
                        <div><span class="detail-label">Ação</span><span class="detail-value">Listar empresas.</span></div>
                    </div>
                </details>
                <details class="endpoint" data-endpoint>
                    <summary>
                        <span class="method method-details">GET</span>
                        <span class="endpoint-path">/companies/{id}</span>
                        <span class="endpoint-description">Consulta uma empresa específica.</span>
                        <span class="chevron">⌄</span>
                    </summary>
                    <div class="endpoint-body">
                        <div><span class="detail-label">Acesso</span><span class="status status-protected">Sanctum</span></div>
                        <div><span class="detail-label">Controller</span><span class="detail-value">CompanyController@show</span></div>
                        <div><span class="detail-label">Parâmetro</span><span class="detail-value">{id} — identificador da empresa.</span></div>
                    </div>
                </details>
                <details class="endpoint" data-endpoint>
                    <summary>
                        <span class="method method-post">POST</span>
                        <span class="endpoint-path">/companies</span>
                        <span class="endpoint-description">Regista uma nova empresa.</span>
                        <span class="chevron">⌄</span>
                    </summary>
                    <div class="endpoint-body">
                        <div><span class="detail-label">Acesso</span><span class="status status-protected">Sanctum</span></div>
                        <div><span class="detail-label">Controller</span><span class="detail-value">CompanyController@store</span></div>
                        <div><span class="detail-label">Ação</span><span class="detail-value">Criar uma empresa.</span></div>
                    </div>
                </details>
                <details class="endpoint" data-endpoint>
                    <summary>
                        <span class="method method-update">PUT</span>
                        <span class="endpoint-path">/companies/{id}</span>
                        <span class="endpoint-description">Atualiza os dados de uma empresa.</span>
                        <span class="chevron">⌄</span>
                    </summary>
                    <div class="endpoint-body">
                        <div><span class="detail-label">Acesso</span><span class="status status-protected">Sanctum</span></div>
                        <div><span class="detail-label">Controller</span><span class="detail-value">CompanyController@update</span></div>
                        <div><span class="detail-label">Parâmetro</span><span class="detail-value">{id} — identificador da empresa.</span></div>
                    </div>
                </details>
                <details class="endpoint" data-endpoint>
                    <summary>
                        <span class="method method-delete">DELETE</span>
                        <span class="endpoint-path">/companies/{id}</span>
                        <span class="endpoint-description">Remove uma empresa.</span>
                        <span class="chevron">⌄</span>
                    </summary>
                    <div class="endpoint-body">
                        <div><span class="detail-label">Acesso</span><span class="status status-protected">Sanctum</span></div>
                        <div><span class="detail-label">Controller</span><span class="detail-value">CompanyController@destroy</span></div>
                        <div><span class="detail-label">Parâmetro</span><span class="detail-value">{id} — identificador da empresa.</span></div>
                    </div>
                </details>
            </div>
        </section>

        <section class="group" data-group>
            <div class="group-heading">
                <h3>Pesquisa global</h3>
                <span class="group-count">1 endpoint · protegido</span>
            </div>
            <div class="endpoint-list">
                <details class="endpoint" data-endpoint>
                    <summary>
                        <span class="method method-search">GET</span>
                        <span class="endpoint-path">/search</span>
                        <span class="endpoint-description">Pesquisa em vários recursos da aplicação.</span>
                        <span class="chevron">⌄</span>
                    </summary>
                    <div class="endpoint-body">
                        <div><span class="detail-label">Acesso</span><span class="status status-protected">Sanctum</span></div>
                        <div><span class="detail-label">Controller</span><span class="detail-value">SearchController@search</span></div>
                        <div><span class="detail-label">Query string</span><span class="detail-value">?query=termo — termo a pesquisar.</span></div>
                    </div>
                </details>
            </div>
        </section>

        <div class="empty-state" id="emptyState">Nenhum endpoint corresponde à pesquisa.</div>

        <footer class="footer">
            Esta página descreve as rotas fornecidas para a documentação. Os campos obrigatórios, exemplos de resposta e códigos de estado dependem da validação e da implementação de cada controller.
        </footer>
    </main>

    <script>

        const searchInput = document.getElementById('endpointSearch');
        const endpoints = [...document.querySelectorAll('[data-endpoint]')];
        const groups = [...document.querySelectorAll('[data-group]')];
        const emptyState = document.getElementById('emptyState');

        searchInput.addEventListener('input', () => {

            const term = searchInput.value.trim().toLowerCase();
            let visibleCount = 0;

            endpoints.forEach((endpoint) => {
                const matches = endpoint.textContent.toLowerCase().includes(term);
                endpoint.style.display = matches ? '' : 'none';
                if (matches) visibleCount++;
            });

            groups.forEach((group) => {
                const hasVisibleEndpoint = [...group.querySelectorAll('[data-endpoint]')]
                    .some((endpoint) => endpoint.style.display !== 'none');
                group.style.display = hasVisibleEndpoint ? '' : 'none';
            });

            emptyState.style.display = visibleCount === 0 ? 'block' : 'none';
        });
    </script>
</body>
</html>