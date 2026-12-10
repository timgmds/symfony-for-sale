<?php

namespace App\Command;

use App\Entity\User;
use App\Repository\UserRepository;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Attribute\Option;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Style\SymfonyStyle;

#[AsCommand(
    name: 'app:purge-registration',
    description: 'Liste et supprime les utilisateurs dont l\'adresse email n\'a pas été vérifiée',
)]
class PurgeRegistrationCommand
{
    public function __construct(
        private readonly UserRepository $userRepository,
    ) {
    }

    public function __invoke(
        SymfonyStyle $io,
        #[Option('Nombre de jours écoulés depuis l\'inscription')] ?string $days = null,
        #[Option('Supprime les utilisateurs listés, après confirmation')] bool $delete = false,
        #[Option('Supprime les utilisateurs listés, sans confirmation')] bool $force = false,
    ): int {
        if (null !== $days && !ctype_digit($days)) {
            $io->error('L\'option --days doit être un nombre entier positif.');

            return Command::INVALID;
        }

        $days = null === $days ? null : (int) $days;
        $users = $this->userRepository->findUnverifiedUsersSince($days);

        if ([] === $users) {
            $io->success('Aucun utilisateur non vérifié.');

            return Command::SUCCESS;
        }

        $now = new \DateTimeImmutable();
        $io->table(
            ['Nom', 'Prénom', 'Email', 'Jours écoulés'],
            array_map(static fn (User $user): array => [
                $user->getLastname(),
                $user->getFirstname(),
                $user->getEmail(),
                $user->getRegisteredAt()?->diff($now)->days,
            ], $users),
        );

        if (!$delete && !$force) {
            return Command::SUCCESS;
        }

        if (!$force && !$io->confirm(sprintf('Supprimer ces %d utilisateurs ?', count($users)), false)) {
            $io->note('Aucun utilisateur supprimé.');

            return Command::SUCCESS;
        }

        $deleted = $this->userRepository->deleteUnverifiedUsersSince($days);
        $io->success(sprintf('%d utilisateur(s) supprimé(s).', $deleted));

        return Command::SUCCESS;
    }
}
