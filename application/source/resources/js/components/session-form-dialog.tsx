import { useForm } from '@inertiajs/react';
import { Upload } from 'lucide-react';
import type { FormEvent } from 'react';
import { useState } from 'react';
import {
    hasSessionResourceErrors,
    SessionFormFields,
} from '@/components/session-form-fields';
import type {
    SessionFormData,
    SessionResource,
} from '@/components/session-form-fields';
import { Button } from '@/components/ui/button';
import {
    Dialog,
    DialogClose,
    DialogContent,
    DialogDescription,
    DialogFooter,
    DialogHeader,
    DialogTitle,
} from '@/components/ui/dialog';

export type EditableSession = {
    id: number;
    title: string;
    season: string | null;
    session_date: string | null;
    description: string | null;
    video_url: string;
    resources: SessionResource[];
};

export function SessionFormDialog({
    session,
    submissionUrl,
    restoreFocusTo,
    onClose,
}: {
    session?: EditableSession;
    submissionUrl: string;
    restoreFocusTo: HTMLElement | null;
    onClose: () => void;
}) {
    const form = useForm<SessionFormData>({
        title: session?.title ?? '',
        season: session?.season ?? '',
        session_date: session?.session_date ?? '',
        description: session?.description ?? '',
        video_url: session?.video_url ?? '',
        resources: [],
    });
    const [removalIds, setRemovalIds] = useState<number[]>([]);

    const submit = (event: FormEvent<HTMLFormElement>) => {
        event.preventDefault();

        if (form.processing || hasSessionResourceErrors(form)) {
            return;
        }

        if (session) {
            form.transform((data) => ({
                ...data,
                _method: 'PATCH',
                remove_resource_ids: removalIds,
            }));
        }

        form.post(submissionUrl, {
            forceFormData: true,
            preserveScroll: true,
            onSuccess: onClose,
        });
    };

    return (
        <Dialog
            open
            onOpenChange={(open) => {
                if (!open && !form.processing) {
                    onClose();
                }
            }}
        >
            <DialogContent
                className="max-h-[90vh] min-w-0 overflow-x-hidden overflow-y-auto sm:max-w-3xl"
                onCloseAutoFocus={(event) => {
                    event.preventDefault();
                    restoreFocusTo?.focus();
                }}
            >
                <DialogHeader>
                    <DialogTitle>
                        {session ? 'Edit session' : 'Add a classroom session'}
                    </DialogTitle>
                    <DialogDescription>
                        {session
                            ? 'Update session details and supporting materials. Removals take effect when you save.'
                            : 'Save the session as a draft. Publish it later when the content is ready for participants.'}
                    </DialogDescription>
                </DialogHeader>
                <form className="flex min-w-0 flex-col gap-6" onSubmit={submit}>
                    <SessionFormFields
                        form={form}
                        existingResources={session?.resources}
                        stagedRemoval={
                            session
                                ? {
                                      ids: removalIds,
                                      onChange: setRemovalIds,
                                  }
                                : undefined
                        }
                        removalError={
                            form.errors[
                                'remove_resource_ids' as keyof SessionFormData
                            ]
                        }
                    />
                    <DialogFooter>
                        <DialogClose asChild>
                            <Button
                                type="button"
                                variant="outline"
                                disabled={form.processing}
                            >
                                Cancel
                            </Button>
                        </DialogClose>
                        <Button type="submit" disabled={form.processing}>
                            <Upload data-icon="inline-start" />
                            {form.processing
                                ? 'Saving...'
                                : session
                                  ? 'Save changes'
                                  : 'Save draft'}
                        </Button>
                    </DialogFooter>
                </form>
            </DialogContent>
        </Dialog>
    );
}
