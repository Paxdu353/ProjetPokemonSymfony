<?php

namespace App\Controller;

use App\Entity\Equipe;
use App\Entity\PokemonEquipe;
use App\Form\PokemonEquipeType;
use App\Repository\PokemonEquipeRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/pokemon/equipe')]
final class PokemonEquipeController extends AbstractController
{
    #[Route(name: 'app_pokemon_equipe_index', methods: ['GET'])]
    public function index(PokemonEquipeRepository $pokemonEquipeRepository): Response
    {
        return $this->render('pokemon_equipe/index.html.twig', [
            'pokemon_equipes' => $pokemonEquipeRepository->findAll(),
        ]);
    }

    #[Route('/new/{id}', name: 'app_pokemon_equipe_new', methods: ['GET', 'POST'])]
    public function new(
        Equipe $equipe,
        Request $request,
        EntityManagerInterface $entityManager
    ): Response {
        if ($equipe->getUser() !== $this->getUser()) {
            throw $this->createAccessDeniedException("Cette équipe ne t'appartient pas.");
        }
        $max = 6 - $equipe->getPokemonEquipes()->count();
        if ($request->isMethod('POST')) {
            $idsString = $request->request->get('pokemonIds', '');
            $ids = array_filter(array_map('intval', explode(',', $idsString)));

            if (count($ids) > $max) {
                $this->addFlash('warning', "Tu ne peux ajouter que $max Pokémon à cette équipe.");
                return $this->redirectToRoute('app_pokemon_equipe_new', ['id' => $equipe->getId()]);
            }


            foreach ($ids as $id) {
                $pkm = new PokemonEquipe();
                $pkm->setPokemonApiId($id);
                $pkm->setEquipe($equipe);
                $pkm->setCreatedAt(new \DateTimeImmutable());

                $entityManager->persist($pkm);
            }

            $entityManager->flush();
            $this->addFlash('success', "Pokémon ajoutés avec succès !");
            return $this->redirectToRoute('app_equipe_show', ['id' => $equipe->getId()]);
        }
        $form = $this->createForm(PokemonEquipeType::class);

        return $this->render('pokemon_equipe/new.html.twig', [
            'form' => $form,
            'equipe' => $equipe,
            'max' => $max,
        ]);
    }

    #[Route('/{id}', name: 'app_pokemon_equipe_show', methods: ['GET'])]
    public function show(PokemonEquipe $pokemonEquipe): Response
    {
        return $this->render('pokemon_equipe/show.html.twig', [
            'pokemon_equipe' => $pokemonEquipe,
        ]);
    }

    #[Route('/{id}/edit', name: 'app_pokemon_equipe_edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, PokemonEquipe $pokemonEquipe, EntityManagerInterface $entityManager): Response
    {
        $form = $this->createForm(PokemonEquipeType::class, $pokemonEquipe);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->flush();

            return $this->redirectToRoute('app_pokemon_equipe_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('pokemon_equipe/edit.html.twig', [
            'pokemon_equipe' => $pokemonEquipe,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_pokemon_equipe_delete', methods: ['POST'])]
    public function delete(Request $request, PokemonEquipe $pokemonEquipe, EntityManagerInterface $entityManager): Response
    {
        if ($this->isCsrfTokenValid('delete'.$pokemonEquipe->getId(), $request->getPayload()->getString('_token'))) {
            $entityManager->remove($pokemonEquipe);
            $entityManager->flush();
        }

        return $this->redirectToRoute('app_pokemon_equipe_index', [], Response::HTTP_SEE_OTHER);
    }
}
