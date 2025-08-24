<?php
    $projetos = [
        ['nome' => 'Travelgram', 'descricao' => 'Rede social onde as pessoas mostram os registros de suas viagens pelo mundo', 'stacks' => ['PHP', 'CSS', 'HTML', 'Javascript'], 'imagem' => './assets/travelgram.svg'],
        ['nome' => 'Página de receita', 'descricao' => 'Página com o passo a passo de uma receita para cupcakes', 'stacks' => ['PHP', 'CSS', 'HTML', 'Javascript'], 'imagem' => './assets/pagina-de-receita.svg'],
        ['nome' => 'Tech News', 'descricao' => 'Homepage de um portal de notícias sobre a área de tecnologia', 'stacks' => ['PHP', 'CSS', 'HTML', 'Javascript'], 'imagem' => './assets/tech-news.svg'],
        ['nome' => 'Refund', 'descricao' => 'Um sistema para pedido e acompanhamento de reembolso ', 'stacks' => ['PHP', 'CSS', 'HTML', 'Javascript'], 'imagem' => './assets/refund.svg'],
        ['nome' => 'Página de turismo', 'descricao' => 'Página com as principais informações para quem quer viajar para Busan', 'stacks' => ['PHP', 'CSS', 'HTML', 'Javascript'], 'imagem' => './assets/pagina-de-turismo.svg'],
        ['nome' => 'Zingen', 'descricao' => 'Landing Page completa e responsiva de um aplicativo de Karaokê', 'stacks' => ['PHP', 'CSS', 'HTML', 'Javascript'], 'imagem' => './assets/zingen.svg'],
    ];

    $techs = [
        ['name' => 'GitHub', 'cor' => 'green'],
        ['name' => 'PHP', 'cor' => 'purple'],
        ['name' => 'CSS', 'cor' => 'blue'],
        ['name' => 'HTML', 'cor' => 'red'],
        ['name' => 'Javascript', 'cor' => 'yellow']
    ];
?>

<main class="h-[921px] bg-[var(--base-gray-500)] flex-1">
    <section class="mt-[72px] m-auto flex flex-col items-center justify-middle">
        <p class="text-[var(--main-red)] text-xl">Meu Trabalho</p>
        <h2 class="text-2xl text-[var(--base-gray-100)] mt-[8px] font-bold font-[family-name:var(--asap)]">Veja os projetos em destaque</h2>
    </section>

    <section class="w-[1040px] mt-[56px] mb-[144px] m-auto grid grid-cols-2 gap-[24px]">
        <?php foreach($projetos as $projeto): ?>
            <div class="m-auto bg-[var(--base-gray-400)] rounded-xl grid grid-cols-2 gap-[4px] border-2 border-transparent hover:border-2 hover:border-[var(--base-gray-200)] duration-300 ease-in-out cursor-pointer">
                <div class="rounded-lg mr-[1px] m-[12px]">
                    <img class="m-auto" src="<?=$projeto['imagem']?>" alt="<?=$projeto['nome']?>">
                </div>
                <div class="ml-[8px] m-[12px]">
                    <div class="mt-[8px] m-auto">
                        <p class="font-bold font-[family-name:var(--asap)] text-base text-[var(--base-gray-100)]"><?=$projeto['nome']?></p>
                        <p class="text-sm font-[family-name:var(--maven-pro)] text-[var(--base-gray-200)] mt-[8px]"><?=$projeto['descricao']?></p>
                    </div>
                    <div class="flex gap-[8px] mt-[31px] mb-[8px] m-auto">
                        <?php foreach($techs as $tech): ?>
                            <?php if (in_array($tech['name'], $projeto['stacks'])): ?>
                                <div>
                                    <span class="bg-[var(--main-<?=$tech['cor']?>)] text-[var(--base-gray-500)] rounded-xl text-xs font-bold px-[8px] py-[2px]"><?=$tech['name']?></span>
                                </div>
                            <?php endif; ?>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </section>
</main>